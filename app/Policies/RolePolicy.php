<?php

namespace App\Policies;

use App\Models\Role;
use App\Models\User;

class RolePolicy
{
    /*
    |--------------------------------------------------------------------------
    | Perfis fundamentais do BeIntern
    |--------------------------------------------------------------------------
    */

    

    /*
    |--------------------------------------------------------------------------
    | 01. Consulta de perfis
    |--------------------------------------------------------------------------
    */

    public function viewAny(User $user): bool
    {
        return $this->isAuthorized($user, 'roles.view');
    }

    public function view(User $user, Role $role): bool
    {
        return $this->isAuthorized($user, 'roles.view')
            && $role->guard_name === 'web';
    }

    /*
    |--------------------------------------------------------------------------
    | 02. Criação de perfis
    |--------------------------------------------------------------------------
    */

    public function create(User $user): bool
    {
        return $this->isAuthorized($user, 'roles.create');
    }

    /*
    |--------------------------------------------------------------------------
    | 03. Actualização de perfis
    |--------------------------------------------------------------------------
    */

    public function update(User $user, Role $role): bool
    {
        return $this->isAuthorized($user, 'roles.update')
            && $role->guard_name === 'web'
            && !$this->isProtectedRole($role);
    }

    /*
    |--------------------------------------------------------------------------
    | 04. Eliminação de perfis
    |--------------------------------------------------------------------------
    */

    public function delete(User $user, Role $role): bool
    {
        return $this->isAuthorized($user, 'roles.delete')
            && $role->guard_name === 'web'
            && !$this->isProtectedRole($role)
            && !$role->users()
                ->withTrashed()
                ->exists();
    }

    /*
    |--------------------------------------------------------------------------
    | 05. Atribuição de permissões
    |--------------------------------------------------------------------------
    */

    public function assignPermissions(
        User $user,
        Role $role
    ): bool {
        return $this->isAuthorized(
            $user,
            'roles.assign-permissions'
        )
            && $role->guard_name === 'web'
            && !$this->isProtectedRole($role);
    }

    /*
    |--------------------------------------------------------------------------
    | 06. Restauração de perfis
    |--------------------------------------------------------------------------
    */

    public function restore(User $user, Role $role): bool
    {
        return false;
    }

    /*
    |--------------------------------------------------------------------------
    | 07. Eliminação definitiva
    |--------------------------------------------------------------------------
    */

    public function forceDelete(User $user, Role $role): bool
    {
        return false;
    }

    /*
    |--------------------------------------------------------------------------
    | 08. Métodos auxiliares de autorização
    |--------------------------------------------------------------------------
    */

    private function isAuthorized(
        User $user,
        string $permission
    ): bool {
        return $user->is_active
            && $user->hasRole('super-admin')
            && $user->can('roles.view')
            && $user->can($permission);
    }

    private function isProtectedRole(Role $role): bool
    {
        return $role->isSystemRole();
    }
}
