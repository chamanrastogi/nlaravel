<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Role;
use App\Models\Permission;
use Illuminate\Database\Seeder;

class RolesAndPermissionsSeeder extends Seeder
{
    public function run(): void
    {
        // Create roles
        $superAdminRole = Role::firstOrCreate(
            ['name' => 'SuperAdmin', 'guard_name' => 'web'],
            ['guard_name' => 'web']
        );

        $editorRole = Role::firstOrCreate(
            ['name' => 'Editor', 'guard_name' => 'web'],
            ['guard_name' => 'web']
        );

        // Create permissions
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
        foreach ($permissionNames as $permission) {
            $permissions[] = Permission::firstOrCreate(
                [
                    'name' => $permission['name'],
                    'guard_name' => 'web',
                ],
                [
                    'group_name' => $permission['group_name'],
                ]
            )->id;
        }

        // Assign all permissions to SuperAdmin role
        $superAdminRole->syncPermissions($permissions);

        // Assign SuperAdmin role to first user
        $user = User::first();
        if ($user) {
            $user->assignRole($superAdminRole->name);
        }
    }
}
