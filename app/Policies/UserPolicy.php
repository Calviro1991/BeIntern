<?php

namespace App\Policies;

use App\Models\User;

class UserPolicy
{
    /*
    |--------------------------------------------------------------------------
    | 01. Consulta de utilizadores
    |--------------------------------------------------------------------------
    */

    /**
     * Determina se o utilizador pode consultar a lista de contas.
     */
    public function viewAny(User $user): bool
    {
        return $user->is_active
            && $user->can('users.view');
    }

    /**
     * Determina se o utilizador pode consultar uma conta.
     */
    public function view(User $user, User $targetUser): bool
    {
        return $user->is_active
            && $user->can('users.view');
    }

    /*
    |--------------------------------------------------------------------------
    | 02. Criação de utilizadores
    |--------------------------------------------------------------------------
    */

    /**
     * Determina se o utilizador pode registar novas contas.
     */
    public function create(User $user): bool
    {
        return $this->viewAny($user)
            && $user->can('users.create');
    }

    /*
    |--------------------------------------------------------------------------
    | 03. Actualização de utilizadores
    |--------------------------------------------------------------------------
    */

    /**
     * Determina se o utilizador pode actualizar uma conta.
     */
    public function update(User $user, User $targetUser): bool
    {
        return $this->view($user, $targetUser)
            && $user->can('users.update')
            && $this->canManageTarget($user, $targetUser);
    }

    /*
    |--------------------------------------------------------------------------
    | 04. Eliminação de utilizadores
    |--------------------------------------------------------------------------
    */

    /**
     * Determina se o utilizador pode eliminar uma conta.
     */
    public function delete(User $user, User $targetUser): bool
    {
        return $this->view($user, $targetUser)
            && $user->can('users.delete')
            && !$user->is($targetUser)
            && !$targetUser->hasRole('super-admin')
            && $this->canManageTarget($user, $targetUser);
    }

    /*
    |--------------------------------------------------------------------------
    | 05. Activação de utilizadores
    |--------------------------------------------------------------------------
    */

    /**
     * Determina se o utilizador pode activar uma conta.
     */
    public function activate(User $user, User $targetUser): bool
    {
        return $this->view($user, $targetUser)
            && $user->can('users.activate')
            && !$targetUser->is_active
            && $this->canManageTarget($user, $targetUser);
    }

    /*
    |--------------------------------------------------------------------------
    | 06. Desactivação de utilizadores
    |--------------------------------------------------------------------------
    */

    /**
     * Determina se o utilizador pode desactivar uma conta.
     */
    public function deactivate(User $user, User $targetUser): bool
    {
        return $this->view($user, $targetUser)
            && $user->can('users.deactivate')
            && !$user->is($targetUser)
            && $targetUser->is_active
            && !$targetUser->hasRole('super-admin')
            && $this->canManageTarget($user, $targetUser);
    }

    /*
    |--------------------------------------------------------------------------
    | 07. Atribuição de perfis
    |--------------------------------------------------------------------------
    */

    /**
     * Determina se o utilizador pode atribuir perfis a uma conta.
     */
    public function assignRoles(User $user, User $targetUser): bool
    {
        return $this->view($user, $targetUser)
            && $user->hasRole('super-admin')
            && $user->can('users.assign-roles')
            && !$user->is($targetUser)
            && !$targetUser->hasRole('super-admin');
    }
    /*
    |--------------------------------------------------------------------------
    | 08. Recuperação de utilizadores eliminados
    |--------------------------------------------------------------------------
    */

    /**
     * A recuperação de contas ainda não está disponível.
     */
    public function restore(User $user, User $targetUser): bool
    {
        return false;
    }

    /*
    |--------------------------------------------------------------------------
    | 09. Eliminação definitiva
    |--------------------------------------------------------------------------
    */

    /**
     * Não permite a eliminação definitiva de utilizadores.
     */
    public function forceDelete(User $user, User $targetUser): bool
    {
        return false;
    }

    /*
    |--------------------------------------------------------------------------
    | 10. Protecção de contas privilegiadas
    |--------------------------------------------------------------------------
    */

    /**
     * Verifica se o utilizador pode gerir a conta de destino.
     */
    private function canManageTarget(
        User $user,
        User $targetUser
    ): bool {
        // Permite gerir a própria conta,
        // desde que possua a permissão necessária.
        if ($user->is($targetUser)) {
            return true;
        }

        // Impede alterações a outras contas de super-administrador.
        if ($targetUser->hasRole('super-admin')) {
            return false;
        }

        // O super-administrador pode gerir as restantes contas.
        if ($user->hasRole('super-admin')) {
            return true;
        }

        // Protege as contas de administrador.
        if ($targetUser->hasRole('admin')) {
            return false;
        }

        // Impede a gestão de contas com permissões
        // que o utilizador autenticado não possui.
        $actorPermissions = $user
            ->getAllPermissions()
            ->pluck('name');

        $targetPermissions = $targetUser
            ->getAllPermissions()
            ->pluck('name');

        return $targetPermissions
            ->diff($actorPermissions)
            ->isEmpty();
    }
}
