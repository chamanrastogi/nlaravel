<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class RolesAndPermissionsSeeder extends Seeder
{
    public function run(): void
    {
        // Optional: Clear cached roles and permissions
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        // Insert roles
        $now = now();

        $roles = [
            ['id' => 1, 'name' => 'SuperAdmin', 'guard_name' => 'web', 'created_at' => $now, 'updated_at' => $now],
            ['id' => 2, 'name' => 'Editor', 'guard_name' => 'web', 'created_at' => $now, 'updated_at' => $now],
        ];

        DB::connection('mongodb')->table('roles')->upsert(
            $roles,
            ['name', 'guard_name'],
            ['updated_at']
        );

        // Insert permissions
        $permissionNames = [
            ['name' => 'smtp.menu', 'group_name' => 'smtp'],
            ['name' => 'smtp.setting', 'group_name' => 'smtp'],
            ['name' => 'site.menu', 'group_name' => 'site'],
            ['name' => 'site.setting', 'group_name' => 'site'],
            ['name' => 'role.menu', 'group_name' => 'role'],
            ['name' => 'role.index', 'group_name' => 'role'],
            ['name' => 'role.create', 'group_name' => 'role'],
            ['name' => 'role.edit', 'group_name' => 'role'],
            ['name' => 'role.delete', 'group_name' => 'role'],
            ['name' => 'permission.index', 'group_name' => 'role'],
            ['name' => 'permission.create', 'group_name' => 'role'],
            ['name' => 'permission.edit', 'group_name' => 'role'],
            ['name' => 'permission.delete', 'group_name' => 'role'],
            ['name' => 'add.roles.permission', 'group_name' => 'role'],
            ['name' => 'all.roles.permission', 'group_name' => 'role'],
            ['name' => 'admin.menu', 'group_name' => 'admin'],
            ['name' => 'all.admin', 'group_name' => 'admin'],
            ['name' => 'add.admin', 'group_name' => 'admin'],
            ['name' => 'all.users', 'group_name' => 'admin'],
            ['name' => 'image_preset.menu', 'group_name' => 'image_preset'],
            ['name' => 'image_preset.index', 'group_name' => 'image_preset'],
            ['name' => 'image_preset.create', 'group_name' => 'image_preset'],
            ['name' => 'image_preset.edit', 'group_name' => 'image_preset'],
            ['name' => 'image_preset.status', 'group_name' => 'image_preset'],
            ['name' => 'image_preset.delete', 'group_name' => 'image_preset'],
        ];

        $permissions = [];
        foreach ($permissionNames as $index => $permission) {
            $permissions[] = [
                'id' => $index + 1,
                'name' => $permission['name'],
                'guard_name' => 'web',
                'group_name' => $permission['group_name'],
                'created_at' => $now,
                'updated_at' => $now,
            ];
        }

        DB::connection('mongodb')->table('permissions')->upsert(
            $permissions,
            ['name', 'guard_name'],
            ['group_name', 'updated_at']
        );

        // Assign all permissions to SuperAdmin (id = 1)
        $rolePermissions = [];
        foreach ($permissions as $permission) {
            $rolePermissions[] = [
                'permission_id' => $permission['id'],
                'role_id' => 1,
            ];
        }

        DB::connection('mongodb')->table('role_has_permissions')->upsert(
            $rolePermissions,
            ['permission_id', 'role_id'],
            []
        );

        // Assign SuperAdmin role to default admin user (id = 1)
        $user = User::find(1);
        if ($user) {
            DB::connection('mongodb')->table('model_has_roles')->upsert(
                [[
                    'role_id' => 1,
                    'model_type' => User::class,
                    'model_id' => $user->getKey(),
                ]],
                ['role_id', 'model_type', 'model_id'],
                []
            );
        }

        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();
    }
}
