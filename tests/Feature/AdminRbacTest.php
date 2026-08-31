<?php

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

uses(RefreshDatabase::class);

beforeEach(function (): void {
    Sanctum::actingAs(User::factory()->create());
});

it('lists roles and permissions', function (): void {
    $this->getJson('/api/admin/roles')->assertOk()->assertJsonPath('success', true);
    $this->getJson('/api/admin/permissions')->assertOk()->assertJsonPath('success', true);
});

it('creates a role', function (): void {
    $this->postJson('/api/admin/roles', ['name' => 'Manager'])
        ->assertCreated()
        ->assertJsonPath('data.name', 'Manager');

    $this->assertDatabaseHas('roles', ['name' => 'Manager']);
});

it('validates uniqueness of role names', function (): void {
    Role::create(['name' => 'Manager', 'guard_name' => 'web']);

    $this->postJson('/api/admin/roles', ['name' => 'Manager'])
        ->assertUnprocessable();
});

it('creates a permission', function (): void {
    $this->postJson('/api/admin/permissions', ['name' => 'analytics.view', 'group_name' => 'analytics'])
        ->assertCreated()
        ->assertJsonPath('data.name', 'analytics.view');
});

it('assigns permissions to a role', function (): void {
    $role = Role::create(['name' => 'Editor', 'guard_name' => 'web']);
    $permission = Permission::create(['name' => 'users.view', 'guard_name' => 'web', 'group_name' => 'users']);

    $this->postJson("/api/admin/roles/{$role->id}/permissions", [
        'permission_ids' => [$permission->id],
    ])->assertOk();

    expect($role->fresh()->hasPermissionTo('users.view'))->toBeTrue();
});

it('assigns roles to a user', function (): void {
    $user = User::factory()->create();
    Role::create(['name' => 'Admin', 'guard_name' => 'sanctum']);

    $this->postJson("/api/admin/users/{$user->id}/roles", [
        'roles' => ['Admin'],
    ])->assertOk();

    expect($user->fresh()->hasRole('Admin'))->toBeTrue();
});

it('removes a role', function (): void {
    $role = Role::create(['name' => 'Temp', 'guard_name' => 'web']);

    $this->deleteJson("/api/admin/roles/{$role->id}")->assertOk();

    $this->assertDatabaseMissing('roles', ['id' => $role->id]);
});
