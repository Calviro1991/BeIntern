<?php

namespace Database\Seeders;

use App\Models\Permission;
use App\Models\Role;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Spatie\Permission\PermissionRegistrar;

class BeInternAccessSeeder extends Seeder
{
    public function run(): void
    {
        app(PermissionRegistrar::class)->forgetCachedPermissions();

        DB::transaction(function (): void {

            $permissions = collect();

            foreach (config('beintern_access.modules') as $module => $data) {

                foreach ($data['permissions'] as $action => $label) {

                    $name = "{$module}.{$action}";

                    $permission = Permission::updateOrCreate(
                        [
                            'name' => $name,
                            'guard_name' => 'web',
                        ],
                        [
                            'display_name' => $label,
                            'description' => $label,
                            'module' => $module,
                        ]
                    );

                    $permissions->put($name, $permission);
                }
            }

            foreach (config('beintern_access.roles') as $name => $data) {

                $role = Role::updateOrCreate(
                    [
                        'name' => $name,
                        'guard_name' => 'web',
                    ],
                    [
                        'display_name' => $data['label'],
                        'description' => $data['description'],
                    ]
                );

                $allowedPermissions = $permissions->filter(
                    fn ($permission, $name) => collect($data['permissions'])
                        ->contains(fn ($pattern) => Str::is($pattern, $name))
                );

                $role->syncPermissions(
                    $allowedPermissions->values()
                );
            }
        });

        app(PermissionRegistrar::class)->forgetCachedPermissions();
    }
}
