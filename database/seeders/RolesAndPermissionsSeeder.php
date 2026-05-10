<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

class RolesAndPermissionsSeeder extends Seeder
{
    public function run(): void
    {
        app()[PermissionRegistrar::class]->forgetCachedPermissions();

        /*
        |--------------------------------------------------------------------------
        | Roles
        |--------------------------------------------------------------------------
        */

        $superAdmin = Role::firstOrCreate(
            ['name' => 'SuperAdmin'],
            ['guard_name' => 'web']
        );

        $editor = Role::firstOrCreate(
            ['name' => 'Editor'],
            ['guard_name' => 'web']
        );

        /*
        |--------------------------------------------------------------------------
        | Permissions
        |--------------------------------------------------------------------------
        */

        $permissions = [

            // SMTP
            ['name' => 'smtp.menu', 'group_name' => 'smtp'],
            ['name' => 'smtp.setting', 'group_name' => 'smtp'],

            // Site
            ['name' => 'site.menu', 'group_name' => 'site'],
            ['name' => 'site.setting', 'group_name' => 'site'],

            // Role & Permission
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

            // Admin
            ['name' => 'admin.menu', 'group_name' => 'admin'],
            ['name' => 'all.admin', 'group_name' => 'admin'],
            ['name' => 'add.admin', 'group_name' => 'admin'],
            ['name' => 'all.users', 'group_name' => 'admin'],

            // Image Preset
            ['name' => 'image_preset.menu', 'group_name' => 'image_preset'],
            ['name' => 'image_preset.index', 'group_name' => 'image_preset'],
            ['name' => 'image_preset.create', 'group_name' => 'image_preset'],
            ['name' => 'image_preset.edit', 'group_name' => 'image_preset'],
            ['name' => 'image_preset.status', 'group_name' => 'image_preset'],
            ['name' => 'image_preset.delete', 'group_name' => 'image_preset'],



            // Category
            ['name' => 'category.menu', 'group_name' => 'category'],
            ['name' => 'category.create', 'group_name' => 'category'],
            ['name' => 'category.index', 'group_name' => 'category'],
            ['name' => 'category.edit', 'group_name' => 'category'],
            ['name' => 'category.status', 'group_name' => 'category'],
            ['name' => 'category.delete', 'group_name' => 'category'],

            // Course
            ['name' => 'course.menu', 'group_name' => 'course'],
            ['name' => 'course.create', 'group_name' => 'course'],
            ['name' => 'course.index', 'group_name' => 'course'],
            ['name' => 'course.edit', 'group_name' => 'course'],
            ['name' => 'course.status', 'group_name' => 'course'],
            ['name' => 'course.delete', 'group_name' => 'course'],

            // Series
            ['name' => 'series.menu', 'group_name' => 'series'],
            ['name' => 'series.create', 'group_name' => 'series'],
            ['name' => 'series.index', 'group_name' => 'series'],
            ['name' => 'series.edit', 'group_name' => 'series'],
            ['name' => 'series.status', 'group_name' => 'series'],
            ['name' => 'series.delete', 'group_name' => 'series'],

            // Topic
            ['name' => 'topic.menu', 'group_name' => 'topic'],
            ['name' => 'topic.create', 'group_name' => 'topic'],
            ['name' => 'topic.index', 'group_name' => 'topic'],
            ['name' => 'topic.edit', 'group_name' => 'topic'],
            ['name' => 'topic.status', 'group_name' => 'topic'],
            ['name' => 'topic.delete', 'group_name' => 'topic'],

            // Question
            ['name' => 'question.menu', 'group_name' => 'question'],
            ['name' => 'question.create', 'group_name' => 'question'],
            ['name' => 'question.index', 'group_name' => 'question'],
            ['name' => 'question.edit', 'group_name' => 'question'],
            ['name' => 'question.status', 'group_name' => 'question'],
            ['name' => 'question.delete', 'group_name' => 'question'],


        ];

        foreach ($permissions as $permission) {
            Permission::firstOrCreate([
                'name' => $permission['name'],
                'guard_name' => 'web',
            ], [
                'group_name' => $permission['group_name'],
            ]);
        }

        /*
        |--------------------------------------------------------------------------
        | Assign Permissions
        |--------------------------------------------------------------------------
        */

        $superAdmin->syncPermissions(Permission::all());

        /*
        |--------------------------------------------------------------------------
        | Assign Role to User
        |--------------------------------------------------------------------------
        */

        $user = User::find(1);

        if ($user) {
            $user->assignRole($superAdmin);
        }
    }
}
