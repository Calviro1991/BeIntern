<?php

namespace Database\Seeders;

use App\Models\Role;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\PermissionRegistrar;

class UserModuleSeeder extends Seeder
{
    public function run(): void
    {
        DB::transaction(function () {

            $permissions = [
                'dashboard.view',
                'users.view',
                'users.create',
                'users.update',
                'users.delete',
                'users.activate',
                'users.deactivate',
                'users.assign-roles',
            ];

            foreach ($permissions as $permission) {

                Permission::findOrCreate(
                    $permission,
                    'web'
                );

            }

            $superAdmin = Role::updateOrCreate(
                [
                    'name' => Role::SUPER_ADMIN,
                    'guard_name' => 'web',
                ],
                [
                    'display_name' => 'Super-Administrador',
                    'description' => 'Administração global do BeIntern.',
                ]
            );

            $admin = Role::updateOrCreate(
                [
                    'name' => Role::ADMIN,
                    'guard_name' => 'web',
                ],
                [
                    'display_name' => 'Administrador',
                    'description' => 'Gestão operacional dos utilizadores.',
                ]
            );

            $collaborator = Role::updateOrCreate(
                [
                    'name' => Role::COLLABORATOR,
                    'guard_name' => 'web',
                ],
                [
                    'display_name' => 'Colaborador',
                    'description' => 'Acesso básico ao BeIntern.',
                ]
            );

            $superAdmin->givePermissionTo($permissions);

            $admin->givePermissionTo([
                'dashboard.view',
                'users.view',
                'users.create',
                'users.update',
                'users.activate',
                'users.deactivate',
            ]);

            $collaborator->givePermissionTo([
                'dashboard.view',
            ]);

        });

        app(PermissionRegistrar::class)
            ->forgetCachedPermissions();
    }
}
