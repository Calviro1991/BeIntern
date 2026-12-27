<?php

namespace App\Policies;

use App\Models\Permission;
use App\Models\User;

class PermissionPolicy
{
    /*
    |--------------------------------------------------------------------------
    | 01. Consulta da lista de permissões
    |--------------------------------------------------------------------------
    */

    public function viewAny(User $user): bool
    {
        return $this->canViewPermissions($user);
    }

    /*
    |--------------------------------------------------------------------------
    | 02. Consulta individual de permissões
    |--------------------------------------------------------------------------
    */

    public function view(
        User $user,
        Permission $permission
    ): bool {
        return $this->canViewPermissions($user)
            && $permission->guard_name === 'web';
    }

    /*
    |--------------------------------------------------------------------------
    | 03. Criação de permissões
    |--------------------------------------------------------------------------
    */

    public function create(User $user): bool
    {
        return false;
    }

    /*
    |--------------------------------------------------------------------------
    | 04. Actualização de permissões
    |--------------------------------------------------------------------------
    */

    public function update(
        User $user,
        Permission $permission
    ): bool {
        return false;
    }

    /*
    |--------------------------------------------------------------------------
    | 05. Eliminação de permissões
    |--------------------------------------------------------------------------
    */

    public function delete(
        User $user,
        Permission $permission
    ): bool {
        return false;
    }

    /*
    |--------------------------------------------------------------------------
    | 06. Restauração de permissões
    |--------------------------------------------------------------------------
    */

    public function restore(
        User $user,
        Permission $permission
    ): bool {
        return false;
    }

    /*
    |--------------------------------------------------------------------------
    | 07. Eliminação definitiva
    |--------------------------------------------------------------------------
    */

    public function forceDelete(
        User $user,
        Permission $permission
    ): bool {
        return false;
    }

    /*
    |--------------------------------------------------------------------------
    | 08. Método auxiliar de autorização
    |--------------------------------------------------------------------------
    */

    private function canViewPermissions(User $user): bool
    {
        return $user->is_active
            && $user->hasRole('super-admin')
            && $user->can('permissions.view');
    }
}
