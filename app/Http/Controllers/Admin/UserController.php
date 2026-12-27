<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;

use App\Http\Requests\Users\AssignUserRolesRequest;
use App\Http\Requests\Users\StoreUserRequest;
use App\Http\Requests\Users\UpdateUserRequest;
use App\Models\Role;
use App\Models\Department;
use App\Models\User;
use App\Services\AuditService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;
use Throwable;

class UserController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | 01. Listagem de utilizadores
    |--------------------------------------------------------------------------
    */

    public function index(Request $request): View
    {
        Gate::authorize('viewAny', User::class);

        $filters = $request->validate([
            'search' => ['nullable', 'string', 'max:150'],
            'department_id' => ['nullable', 'integer'],
            'status' => ['nullable', 'in:active,inactive'],
        ]);

        $query = User::query()
            ->with(['department', 'roles']);

        if (filled($filters['search'] ?? null)) {

            $search = $filters['search'];

            $query->where(function ($query) use ($search) {
                $query->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhere('employee_number', 'like', "%{$search}%")
                    ->orWhere('phone', 'like', "%{$search}%");
            });
        }

        if (filled($filters['department_id'] ?? null)) {

            $query->where(
                'department_id',
                $filters['department_id']
            );
        }

        if (($filters['status'] ?? null) === 'active') {
            $query->active();
        }

        if (($filters['status'] ?? null) === 'inactive') {
            $query->inactive();
        }

        $users = $query
            ->orderBy('name')
            ->orderBy('id')
            ->paginate(15)
            ->withQueryString();

        $departments = Department::query()
            ->orderByDesc('is_active')
            ->orderBy('name')
            ->get([
                'id',
                'name',
                'is_active',
            ]);

        $statistics = [
            'total' => User::count(),
            'active' => User::active()->count(),
            'inactive' => User::inactive()->count(),
        ];

        return view('users.index', compact(
            'users',
            'departments',
            'statistics'
        ));
    }

    /*
    |--------------------------------------------------------------------------
    | 02. Formulário de registo
    |--------------------------------------------------------------------------
    */

    public function create(): View
    {
        Gate::authorize('create', User::class);

        $departments = Department::active()
            ->orderBy('name')
            ->get(['id', 'name']);

        return view('users.create', compact('departments'));
    }

    /*
    |--------------------------------------------------------------------------
    | 03. Registo de utilizadores
    |--------------------------------------------------------------------------
    */

    public function store(
        StoreUserRequest $request
    ): RedirectResponse {

        Gate::authorize('create', User::class);

        $data = $request->validated();

        unset(
            $data['avatar'],
            $data['password_confirmation']
        );

        $avatarPath = null;

        try {

            if ($request->hasFile('avatar')) {

                $avatarPath = $request->file('avatar')
                    ->store('avatars', 'public');

                if (!$avatarPath) {
                    throw new \RuntimeException(
                        'Não foi possível guardar a fotografia.'
                    );
                }

                $data['avatar'] = $avatarPath;
            }

            $user = DB::transaction(function () use ($data) {

                if (isset($data['department_id'])) {

                    $department = Department::query()
                        ->withTrashed()
                        ->lockForUpdate()
                        ->find($data['department_id']);

                    if (
                        !$department
                        || $department->trashed()
                        || !$department->is_active
                    ) {
                        throw ValidationException::withMessages([
                            'department_id' =>
                            'O departamento seleccionado já não está '
                                . 'disponível para associação.',
                        ]);
                    }
                }

                $defaultRole = Role::query()
                    ->where('name', Role::COLLABORATOR)
                    ->where('guard_name', 'web')
                    ->firstOrFail();

                $user = User::create($data);

                $user->assignRole($defaultRole);

                app(AuditService::class)->log(
                    'user.created',
                    'users',
                    'Utilizador criado.',
                    $user,
                    [],
                    [
                        'department_id' => $user->department_id,
                        'role_ids' => [$defaultRole->id],
                    ]
                );

                return $user;
            }, 3);
        } catch (Throwable $exception) {

            if ($avatarPath) {
                Storage::disk('public')->delete($avatarPath);
            }

            throw $exception;
        }

        return redirect()
            ->route('users.show', $user)
            ->with(
                'success',
                'Utilizador registado com sucesso.'
            );
    }

    /*
    |--------------------------------------------------------------------------
    | 04. Consulta individual
    |--------------------------------------------------------------------------
    */

    public function show(User $user): View
    {
        Gate::authorize('view', $user);

        $user->load([
            'department',
            'roles',
            'permissions',
        ]);

        return view('users.show', compact('user'));
    }

    /*
    |--------------------------------------------------------------------------
    | 05. Formulário de edição
    |--------------------------------------------------------------------------
    */

    public function edit(User $user): View
    {
        Gate::authorize('update', $user);

        $departments = Department::query()
            ->where(function ($query) use ($user) {

                $query->where('is_active', true);

                if ($user->department_id !== null) {
                    $query->orWhere('id', $user->department_id);
                }
            })
            ->orderByDesc('is_active')
            ->orderBy('name')
            ->get([
                'id',
                'name',
                'is_active',
            ]);

        return view('users.edit', compact(
            'user',
            'departments'
        ));
    }

    /*
    |--------------------------------------------------------------------------
    | 06. Actualização de utilizadores
    |--------------------------------------------------------------------------
    */

    public function update(
        UpdateUserRequest $request,
        User $user
    ): RedirectResponse {

        Gate::authorize('update', $user);

        $data = $request->validated();

        unset(
            $data['avatar'],
            $data['password_confirmation'],
            $data['is_active']
        );

        if (empty($data['password'])) {
            unset($data['password']);
        }

        $oldEmail = null;
        $oldAvatar = null;
        $newAvatar = null;
        $credentialsChanged = false;

        try {

            if ($request->hasFile('avatar')) {

                $newAvatar = $request->file('avatar')
                    ->store('avatars', 'public');

                if (!$newAvatar) {
                    throw new \RuntimeException(
                        'Não foi possível guardar a fotografia.'
                    );
                }

                $data['avatar'] = $newAvatar;
            }

            DB::transaction(function () use (
                $user,
                $data,
                &$oldEmail,
                &$oldAvatar,
                &$credentialsChanged
            ) {

                /*
                |----------------------------------------------------------
                | Identificar e bloquear os departamentos
                |----------------------------------------------------------
                */

                $departmentId = array_key_exists(
                    'department_id',
                    $data
                )
                    ? $data['department_id']
                    : $user->department_id;

                $departmentIds = collect([
                    $user->department_id,
                    $departmentId,
                ])
                    ->filter(fn($id) => $id !== null)
                    ->map(fn($id) => (int) $id)
                    ->unique()
                    ->sort()
                    ->values()
                    ->all();

                $departments = Department::query()
                    ->withTrashed()
                    ->whereIn('id', $departmentIds)
                    ->orderBy('id')
                    ->lockForUpdate()
                    ->get()
                    ->keyBy('id');

                /*
                |----------------------------------------------------------
                | Bloquear e autorizar novamente o utilizador
                |----------------------------------------------------------
                */

                $lockedUser = User::query()
                    ->lockForUpdate()
                    ->findOrFail($user->id);

                Gate::authorize('update', $lockedUser);

                if (
                    $lockedUser->department_id !==
                    $user->department_id
                ) {
                    throw ValidationException::withMessages([
                        'department_id' =>
                        'O departamento do utilizador foi alterado '
                            . 'por outra operação. Actualize a página '
                            . 'e tente novamente.',
                    ]);
                }

                /*
                |----------------------------------------------------------
                | Validar o departamento pretendido
                |----------------------------------------------------------
                */

                if ($departmentId !== null) {

                    $department = $departments->get(
                        (int) $departmentId
                    );

                    $sameDepartment =
                        $lockedUser->department_id !== null
                        && (int) $lockedUser->department_id
                        === (int) $departmentId;

                    if (
                        !$department
                        || $department->trashed()
                        || (
                            !$department->is_active
                            && (
                                !$sameDepartment
                                || $lockedUser->is_active
                            )
                        )
                    ) {
                        throw ValidationException::withMessages([
                            'department_id' =>
                            'O departamento seleccionado não está '
                                . 'disponível para este utilizador.',
                        ]);
                    }
                }

                /*
                |----------------------------------------------------------
                | Proteger contas pendentes de primeira activação
                |----------------------------------------------------------
                */

                if (
                    $lockedUser->requiresInitialActivation()
                    && array_key_exists('password', $data)
                ) {
                    throw ValidationException::withMessages([
                        'password' =>
                        'Esta conta aguarda a primeira activação. '
                            . 'As credenciais iniciais serão preparadas '
                            . 'durante a activação.',
                    ]);
                }

                /*
                |----------------------------------------------------------
                | Preservar os dados anteriores
                |----------------------------------------------------------
                */

                $oldEmail = $lockedUser->email;
                $oldAvatar = $lockedUser->avatar;

                $auditBefore = $lockedUser->only([
                    'name',
                    'department_id',
                    'is_active',
                ]);

                $lockedUser->fill($data);

                if ($lockedUser->isDirty('email')) {
                    $lockedUser->email_verified_at = null;
                }

                $credentialsChanged = $lockedUser->isDirty([
                    'password',
                    'email',
                ]);

                if ($credentialsChanged) {
                    $lockedUser->remember_token = null;
                }

                $lockedUser->save();

                $auditAfter = $lockedUser->only([
                    'name',
                    'department_id',
                    'is_active',
                ]);

                if (
                    $auditBefore !== $auditAfter
                    || $credentialsChanged
                    || $lockedUser->wasChanged('avatar')
                ) {
                    app(AuditService::class)->log(
                        'user.updated',
                        'users',
                        'Dados do utilizador actualizados.',
                        $lockedUser,
                        $auditBefore,
                        $auditAfter
                    );
                }

                if ($credentialsChanged) {

                    $this->invalidateSessions(
                        $lockedUser,
                        $oldEmail
                    );
                }
            }, 3);
        } catch (Throwable $exception) {

            if ($newAvatar) {
                Storage::disk('public')->delete($newAvatar);
            }

            throw $exception;
        }

        /*
        |--------------------------------------------------------------------------
        | Eliminar a fotografia anterior
        |--------------------------------------------------------------------------
        */

        if (
            $newAvatar
            && $oldAvatar
            && $newAvatar !== $oldAvatar
            && str_starts_with($oldAvatar, 'avatars/')
        ) {
            Storage::disk('public')->delete($oldAvatar);
        }

        /*
        |--------------------------------------------------------------------------
        | Terminar a sessão quando as próprias credenciais são alteradas
        |--------------------------------------------------------------------------
        */

        if (
            $credentialsChanged
            && $request->user()->is($user)
        ) {
            Auth::guard('web')->logout();

            $request->session()->invalidate();

            $request->session()->regenerateToken();

            return redirect()
                ->route('login')
                ->with(
                    'success',
                    'Credenciais actualizadas com sucesso. '
                        . 'Inicie sessão novamente.'
                );
        }

        return redirect()
            ->route('users.show', $user)
            ->with(
                'success',
                'Utilizador actualizado com sucesso.'
            );
    }

    /*
    |--------------------------------------------------------------------------
    | 07. Eliminação lógica
    |--------------------------------------------------------------------------
    */

    public function destroy(
        User $user
    ): RedirectResponse {

        Gate::authorize('delete', $user);

        DB::transaction(function () use ($user) {

            $lockedUser = User::query()
                ->lockForUpdate()
                ->findOrFail($user->id);

            Gate::authorize('delete', $lockedUser);

            $previousActive = $lockedUser->isActive();

            $lockedUser->is_active = false;
            $lockedUser->remember_token = null;

            $lockedUser->save();

            $this->invalidateSessions($lockedUser);

            $lockedUser->delete();

            app(AuditService::class)->log(
                'user.deleted',
                'users',
                'Utilizador eliminado logicamente.',
                $lockedUser,
                ['is_active' => $previousActive],
                [
                    'is_active' => false,
                    'deleted' => true,
                ]
            );
        }, 3);

        return redirect()
            ->route('users.index')
            ->with(
                'success',
                'Utilizador eliminado com sucesso.'
            );
    }

    /*
    |--------------------------------------------------------------------------
    | 08. Activação de utilizadores
    |--------------------------------------------------------------------------
    */

    /**
     * Activar uma conta e preparar as credenciais
     * iniciais quando necessário.
     */
    public function activate(User $user): RedirectResponse
    {
        Gate::authorize('activate', $user);

        $result = DB::transaction(function () use ($user) {

            /*
            |--------------------------------------------------------------
            | Bloquear o departamento associado
            |--------------------------------------------------------------
            */

            $department = null;

            if ($user->department_id !== null) {

                $department = Department::query()
                    ->withTrashed()
                    ->lockForUpdate()
                    ->find($user->department_id);
            }

            /*
            |--------------------------------------------------------------
            | Bloquear e autorizar novamente o utilizador
            |--------------------------------------------------------------
            */

            $lockedUser = User::query()
                ->lockForUpdate()
                ->findOrFail($user->id);

            Gate::authorize('activate', $lockedUser);

            /*
            |--------------------------------------------------------------
            | Detectar alterações concorrentes
            |--------------------------------------------------------------
            */

            if (
                $lockedUser->department_id !==
                $user->department_id
            ) {
                throw ValidationException::withMessages([
                    'department_id' =>
                    'O departamento do utilizador foi alterado. '
                        . 'Actualize a página e tente novamente.',
                ]);
            }

            /*
            |--------------------------------------------------------------
            | Validar o estado do departamento
            |--------------------------------------------------------------
            */

            if (
                $lockedUser->department_id !== null
                && (
                    !$department
                    || $department->trashed()
                    || !$department->is_active
                )
            ) {
                throw ValidationException::withMessages([
                    'department_id' =>
                    'Não é possível activar este utilizador porque '
                        . 'o departamento associado está inactivo '
                        . 'ou indisponível.',
                ]);
            }

            /*
            |--------------------------------------------------------------
            | Impedir activações repetidas
            |--------------------------------------------------------------
            */

            if ($lockedUser->isActive()) {
                return 'already_active';
            }

            /*
            |--------------------------------------------------------------
            | Preservar o estado anterior para auditoria
            |--------------------------------------------------------------
            */

            $auditBefore = [
                'is_active' => $lockedUser->isActive(),
                'requires_initial_activation' =>
                $lockedUser->requiresInitialActivation(),
                'must_change_password' =>
                $lockedUser->mustChangePassword(),
            ];

            $initialActivation =
                $lockedUser->requiresInitialActivation();

            /*
            |--------------------------------------------------------------
            | Preparar as credenciais de primeiro acesso
            |--------------------------------------------------------------
            */

            if ($initialActivation) {

                $this->prepareInitialCredentials($lockedUser);
            }

            /*
            |--------------------------------------------------------------
            | Activar a conta
            |--------------------------------------------------------------
            */

            $lockedUser->is_active = true;

            $lockedUser->saveOrFail();

            /*
            |--------------------------------------------------------------
            | Invalidar sessões e tokens antigos
            |--------------------------------------------------------------
            */

            if ($initialActivation) {

                $this->invalidateSessions($lockedUser);
            }

            /*
            |--------------------------------------------------------------
            | Registar a operação de auditoria
            |--------------------------------------------------------------
            */

            app(AuditService::class)->log(
                'user.activated',
                'users',
                $initialActivation
                    ? 'Conta activada e credenciais iniciais preparadas.'
                    : 'Conta de utilizador activada.',
                $lockedUser,
                $auditBefore,
                [
                    'is_active' => $lockedUser->isActive(),
                    'requires_initial_activation' =>
                    $lockedUser->requiresInitialActivation(),
                    'must_change_password' =>
                    $lockedUser->mustChangePassword(),
                ]
            );

            return $initialActivation
                ? 'initial_activation'
                : 'reactivation';
        }, 3);

        /*
        |--------------------------------------------------------------------------
        | Apresentar o resultado da operação
        |--------------------------------------------------------------------------
        */

        if ($result === 'already_active') {

            return back()->with(
                'info',
                'Esta conta já se encontra activa.'
            );
        }

        if ($result === 'initial_activation') {

            return back()->with(
                'success',
                'Conta activada com sucesso. '
                    . 'O utilizador deverá personalizar a sua '
                    . 'palavra-passe no primeiro acesso.'
            );
        }

        return back()->with(
            'success',
            'Conta activada com sucesso.'
        );
    }

    /*
    |--------------------------------------------------------------------------
    | 09. Desactivação de utilizadores
    |--------------------------------------------------------------------------
    */

    /**
     * Desactivar uma conta preservando as credenciais
     * e o estado de personalização.
     */
    public function deactivate(
        User $user
    ): RedirectResponse {

        Gate::authorize('deactivate', $user);

        $changed = DB::transaction(function () use ($user) {

            $lockedUser = User::query()
                ->lockForUpdate()
                ->findOrFail($user->id);

            Gate::authorize('deactivate', $lockedUser);

            if (!$lockedUser->isActive()) {
                return false;
            }

            $lockedUser->is_active = false;
            $lockedUser->remember_token = null;

            $lockedUser->saveOrFail();

            $this->invalidateSessions($lockedUser);

            app(AuditService::class)->log(
                'user.deactivated',
                'users',
                'Conta de utilizador desactivada.',
                $lockedUser,
                ['is_active' => true],
                ['is_active' => false]
            );

            return true;
        }, 3);

        if (!$changed) {

            return back()->with(
                'info',
                'Esta conta já se encontra desactivada.'
            );
        }

        return back()->with(
            'success',
            'Conta desactivada com sucesso.'
        );
    }

    /*
    |--------------------------------------------------------------------------
    | 10. Formulário de atribuição de perfis
    |--------------------------------------------------------------------------
    */

    public function editRoles(User $user): View
    {
        Gate::authorize('assignRoles', $user);

        $user->load([
            'department',
            'roles',
            'permissions',
        ]);

        $roles = Role::query()
            ->where('guard_name', 'web')
            ->where('name', '!=', Role::SUPER_ADMIN)
            ->withCount('permissions')
            ->orderBy('display_name')
            ->get();

        $selectedRoles = $user->roles
            ->pluck('id')
            ->map(fn($id) => (int) $id)
            ->all();

        return view('users.roles', compact(
            'user',
            'roles',
            'selectedRoles'
        ));
    }

    /*
    |--------------------------------------------------------------------------
    | 11. Actualização dos perfis
    |--------------------------------------------------------------------------
    */

    public function updateRoles(
        AssignUserRolesRequest $request,
        User $user
    ): RedirectResponse {

        Gate::authorize('assignRoles', $user);

        $roleIds = collect($request->validated('roles'))
            ->map(fn($id) => (int) $id)
            ->unique()
            ->sort()
            ->values()
            ->all();

        $changed = DB::transaction(function () use (
            $user,
            $roleIds
        ) {

            $roles = Role::query()
                ->where('guard_name', 'web')
                ->where('name', '!=', Role::SUPER_ADMIN)
                ->whereIn('id', $roleIds)
                ->orderBy('id')
                ->lockForUpdate()
                ->get();

            if ($roles->count() !== count($roleIds)) {

                throw ValidationException::withMessages([
                    'roles' =>
                    'Um ou mais perfis seleccionados '
                        . 'já não estão disponíveis.',
                ]);
            }

            $lockedUser = User::query()
                ->lockForUpdate()
                ->findOrFail($user->id);

            Gate::authorize('assignRoles', $lockedUser);

            $currentRoleIds = $lockedUser->roles()
                ->pluck('roles.id')
                ->map(fn($id) => (int) $id)
                ->sort()
                ->values()
                ->all();

            if ($currentRoleIds === $roleIds) {
                return false;
            }

            $lockedUser->syncRoles($roles);

            app(AuditService::class)->log(
                'user.roles_updated',
                'users',
                'Perfis de acesso actualizados.',
                $lockedUser,
                ['role_ids' => $currentRoleIds],
                ['role_ids' => $roleIds]
            );

            $lockedUser->remember_token = null;

            $lockedUser->save();

            $this->invalidateSessions($lockedUser);

            return true;
        }, 3);

        if (!$changed) {

            return redirect()
                ->route('users.show', $user)
                ->with(
                    'info',
                    'Não foram efectuadas alterações nos perfis.'
                );
        }

        return redirect()
            ->route('users.show', $user)
            ->with(
                'success',
                'Perfis de acesso actualizados com sucesso.'
            );
    }

    /*
    |--------------------------------------------------------------------------
    | 12. Preparação das credenciais iniciais
    |--------------------------------------------------------------------------
    */

    /**
     * Preparar as credenciais de uma conta elegível.
     *
     * Este método deve ser executado dentro de uma
     * transacção, com o utilizador bloqueado.
     */
    private function prepareInitialCredentials(
        User $user
    ): void {

        if (!$user->requiresInitialActivation()) {
            return;
        }

        /*
        |--------------------------------------------------------------------------
        | Proteger contas com credenciais anteriormente personalizadas
        |--------------------------------------------------------------------------
        */

        if (
            $user->isActive()
            || $user->password_changed_at !== null
            || $user->mustChangePassword()
        ) {
            throw ValidationException::withMessages([
                'activation' =>
                'O estado das credenciais desta conta é '
                    . 'incompatível com a primeira activação. '
                    . 'Solicite uma revisão administrativa.',
            ]);
        }

        /*
        |--------------------------------------------------------------------------
        | Restringir a credencial partilhada ao desenvolvimento local
        |--------------------------------------------------------------------------
        */

        if (!app()->environment('local')) {

            throw ValidationException::withMessages([
                'activation' =>
                'A preparação de credenciais iniciais partilhadas '
                    . 'não está autorizada neste ambiente.',
            ]);
        }

        /*
        |--------------------------------------------------------------------------
        | Preparar a palavra-passe inicial
        |--------------------------------------------------------------------------
        */

        $user->forceFill([
            'password' => Hash::make('1234567890'),
            'requires_initial_activation' => false,
            'must_change_password' => true,
            'password_changed_at' => null,
            'remember_token' => null,
        ]);
    }

    /*
    |--------------------------------------------------------------------------
    | 13. Métodos auxiliares de segurança
    |--------------------------------------------------------------------------
    */

    /**
     * Invalidar as sessões activas do utilizador
     * e os pedidos pendentes de recuperação de senha.
     */
    private function invalidateSessions(
        User $user,
        ?string $previousEmail = null
    ): void {

        DB::table('users')
            ->where('id', $user->id)
            ->increment('session_version');

        DB::table('sessions')
            ->where('user_id', $user->id)
            ->delete();

        $emails = array_values(
            array_unique(
                array_filter([
                    $user->email,
                    $previousEmail,
                ])
            )
        );

        DB::table('password_reset_tokens')
            ->whereIn('email', $emails)
            ->delete();
    }
}
