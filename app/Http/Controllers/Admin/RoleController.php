<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;

use App\Http\Requests\Roles\StoreRoleRequest;
use App\Http\Requests\Roles\UpdateRoleRequest;
use App\Models\Role;
use App\Models\Permission;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class RoleController extends Controller
{
    /**
     * Apresenta a listagem dos perfis de acesso.
     */
    public function index(Request $request): View
    {
        Gate::authorize('viewAny', Role::class);

        $request->validate([
            'search' => ['nullable', 'string', 'max:150'],
        ]);

        $search = trim((string) $request->input('search', ''));

        $roles = Role::query()
            ->where('guard_name', 'web')
            ->withCount(['users', 'permissions'])
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($query) use ($search) {
                    $query->where('name', 'like', "%{$search}%")
                        ->orWhere('display_name', 'like', "%{$search}%")
                        ->orWhere('description', 'like', "%{$search}%");
                });
            })
            ->orderBy('display_name')
            ->paginate(15)
            ->withQueryString();

        $statistics = [
            'total_roles' => Role::where('guard_name', 'web')
                ->count(),

            'system_roles' => Role::where('guard_name', 'web')
                ->whereIn('name', $this->protectedRoles())
                ->count(),

            'custom_roles' => Role::where('guard_name', 'web')
                ->whereNotIn('name', $this->protectedRoles())
                ->count(),

            'total_permissions' => Permission::where('guard_name', 'web')
                ->count(),
        ];

        return view('roles.index', compact(
            'roles',
            'statistics',
            'search'
        ));
    }

    /**
     * Apresenta o formulário de criação de perfil.
     */
    public function create(): View
    {
        Gate::authorize('create', Role::class);

        $permissions = $this->groupedPermissions();

        return view('roles.create', compact('permissions'));
    }

    /**
     * Regista um novo perfil personalizado.
     */
    public function store(
        StoreRoleRequest $request
    ): RedirectResponse {
        Gate::authorize('create', Role::class);

        $data = $request->validated();

        $role = DB::transaction(function () use ($data) {

            $role = Role::create([
                'name' => $data['name'],
                'display_name' => $data['display_name'],
                'description' => $data['description'] ?? null,
                'guard_name' => 'web',
            ]);

            $permissions = Permission::query()
                ->where('guard_name', 'web')
                ->whereIn('id', $data['permissions'] ?? [])
                ->get();

            $role->syncPermissions($permissions);

            return $role;
        });

        return redirect()
            ->route('roles.show', $role)
            ->with('success', 'Perfil criado com sucesso.');
    }

    /**
     * Apresenta os detalhes de um perfil.
     */
    public function show(Role $role): View
    {
        Gate::authorize('view', $role);

        $role->load('permissions');

        $role->loadCount(['users', 'permissions']);

        $permissions = $role->permissions
            ->sortBy('display_name')
            ->groupBy('module');

        $isProtected = $this->isProtected($role);

        return view('roles.show', compact(
            'role',
            'permissions',
            'isProtected'
        ));
    }

    /**
     * Apresenta o formulário de edição.
     */
    public function edit(Role $role): View
    {
        abort_if($role->isSystemRole(), 403);
        Gate::authorize('update', $role);
        Gate::authorize('assignPermissions', $role);

        $permissions = $this->groupedPermissions();

        $selectedPermissions = $role->permissions()
            ->pluck('permissions.id')
            ->all();

        return view('roles.edit', compact(
            'role',
            'permissions',
            'selectedPermissions'
        ));
    }

    /**
     * Actualiza um perfil personalizado.
     */
    public function update(
        UpdateRoleRequest $request,
        Role $role
    ): RedirectResponse {
        abort_if($role->isSystemRole(), 403);
        Gate::authorize('update', $role);
        Gate::authorize('assignPermissions', $role);

        $data = $request->validated();

        DB::transaction(function () use ($role, $data) {

            $lockedRole = Role::query()
                ->lockForUpdate()
                ->findOrFail($role->id);

            abort_if($lockedRole->isSystemRole(), 403);
            Gate::authorize('update', $lockedRole);
            Gate::authorize('assignPermissions', $lockedRole);

            $lockedRole->update([
                'name' => $data['name'],
                'display_name' => $data['display_name'],
                'description' => $data['description'] ?? null,
            ]);

            if (array_key_exists('permissions', $data)) {

                $permissions = Permission::query()
                    ->where('guard_name', 'web')
                    ->whereIn('id', $data['permissions'] ?? [])
                    ->get();

                $lockedRole->syncPermissions($permissions);
            }
        });

        return redirect()
            ->route('roles.show', $role)
            ->with('success', 'Perfil actualizado com sucesso.');
    }

    /**
     * Elimina um perfil personalizado.
     */
    public function destroy(Role $role): RedirectResponse
    {
        abort_if($role->isSystemRole(), 403);
        Gate::authorize('delete', $role);

        $deleted = DB::transaction(function () use ($role) {

            $lockedRole = Role::query()
                ->lockForUpdate()
                ->findOrFail($role->id);

            abort_if($lockedRole->isSystemRole(), 403);
            Gate::authorize('delete', $lockedRole);

            if ($lockedRole->users()->withTrashed()->exists()) {
                return false;
            }

            return (bool) $lockedRole->delete();
        });

        if (!$deleted) {
            return back()->with(
                'error',
                'Não foi possível eliminar o perfil.'
            );
        }

        return redirect()
            ->route('roles.index')
            ->with('success', 'Perfil eliminado com sucesso.');
    }

    /**
     * Organiza as permissões por módulo.
     */
    private function groupedPermissions()
    {
        return Permission::query()
            ->where('guard_name', 'web')
            ->orderBy('module')
            ->orderBy('display_name')
            ->get()
            ->groupBy('module');
    }

    /**
     * Identifica os perfis fundamentais do sistema.
     */
    private function protectedRoles(): array
    {
        return array_keys(config('beintern_access.roles', []));
    }

    /**
     * Verifica se o perfil é protegido.
     */
    private function isProtected(Role $role): bool
    {
        return in_array(
            $role->name,
            $this->protectedRoles(),
            true
        );
    }
}
