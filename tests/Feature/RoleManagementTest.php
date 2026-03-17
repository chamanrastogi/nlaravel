<?php

use App\Models\User;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

beforeEach(function () {
    app(PermissionRegistrar::class)->forgetCachedPermissions();
});

it('updates a role name through the edit role page', function () {
    $admin = User::factory()->create([
        'role' => 'admin',
    ]);

    $editPermission = Permission::query()->create([
        'name' => 'role.edit',
        'group_name' => 'role',
    ]);

    $admin->givePermissionTo($editPermission);

    $role = Role::query()->create([
        'name' => 'Support',
    ]);

    $this->actingAs($admin)
        ->patch(route('roles.update', $role), [
            'name' => 'Team Lead',
        ])
        ->assertRedirect(route('roles.index'))
        ->assertSessionHasNoErrors();

    expect($role->fresh()->name)->toBe('Team Lead');
});

it('syncs role permissions from the role permission edit page', function () {
    $admin = User::factory()->create([
        'role' => 'admin',
    ]);

    $role = Role::query()->create([
        'name' => 'Manager',
    ]);

    $viewPermission = Permission::query()->create([
        'name' => 'reports.view',
        'group_name' => 'reports',
    ]);

    $exportPermission = Permission::query()->create([
        'name' => 'reports.export',
        'group_name' => 'reports',
    ]);

    $deletePermission = Permission::query()->create([
        'name' => 'reports.delete',
        'group_name' => 'reports',
    ]);

    $role->givePermissionTo($viewPermission);

    $this->actingAs($admin)
        ->patch(route('admin.roles.update', $role), [
            'permission' => [
                $exportPermission->id,
                $deletePermission->id,
            ],
        ])
        ->assertRedirect(route('all.roles.permission'))
        ->assertSessionHasNoErrors();

    expect($role->fresh()->permissions->pluck('name')->sort()->values()->all())
        ->toBe(['reports.delete', 'reports.export']);
});

it('validates role names are unique when updating', function () {
    $admin = User::factory()->create([
        'role' => 'admin',
    ]);

    $editPermission = Permission::query()->create([
        'name' => 'role.edit',
        'group_name' => 'role',
    ]);

    $admin->givePermissionTo($editPermission);

    Role::query()->create([
        'name' => 'Manager',
    ]);

    $role = Role::query()->create([
        'name' => 'Support',
    ]);

    $this->actingAs($admin)
        ->from(route('roles.edit', $role))
        ->patch(route('roles.update', $role), [
            'name' => 'Manager',
        ])
        ->assertRedirect(route('roles.edit', $role))
        ->assertSessionHasErrors(['name']);
});
