<?php

use App\Models\SiteSetting;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

uses(RefreshDatabase::class);

function seedPermission(string $name): Permission
{
    return Permission::create([
        'name' => $name,
        'guard_name' => 'sanctum',
        'group_name' => (string) str($name)->before('.'),
    ]);
}

function grantedUser(string ...$permissions): User
{
    $user = User::factory()->create();
    Sanctum::actingAs($user);

    foreach ($permissions as $permission) {
        seedPermission($permission);
        $user->givePermissionTo($permission);
    }

    return $user;
}

it('denies CRUD for a user without the required permission', function (): void {
    $user = User::factory()->create();
    Sanctum::actingAs($user);

    $this->getJson('/api/admin/site_settings')->assertForbidden();
});

it('grants listing only with the resource view permission', function (): void {
    grantedUser('site_settings.view');

    $this->getJson('/api/admin/site_settings')
        ->assertOk()
        ->assertJsonPath('success', true);
});

it('denies create without the create permission', function (): void {
    grantedUser('site_settings.view');

    $this->postJson('/api/admin/site_settings', ['site_title' => 'Nope'])
        ->assertForbidden();
});

it('grants create with the create permission', function (): void {
    grantedUser('site_settings.create');

    $this->postJson('/api/admin/site_settings', [
        'site_title' => 'Allowed',
        'app_name' => 'App',
        'email' => 'allowed@example.com',
        'phone' => '1',
    ])->assertCreated();
});

it('maps update and delete to their own permissions', function (): void {
    $user = grantedUser('site_settings.view', 'site_settings.update');

    $model = SiteSetting::query()->create([
        'site_title' => 'Perm Check',
        'app_name' => 'A',
        'email' => 'perm@example.com',
        'phone' => null,
        'logo' => null,
        'favicon' => null,
    ]);

    $this->putJson("/api/admin/site_settings/{$model->id}", [
        'site_title' => 'Updated',
        'app_name' => 'A',
        'email' => 'perm@example.com',
        'phone' => null,
        'logo' => null,
        'favicon' => null,
    ])->assertOk();

    $this->deleteJson("/api/admin/site_settings/{$model->id}")->assertForbidden();
});

it('bypasses enforcement for a super admin role', function (): void {
    $user = User::factory()->create();
    Sanctum::actingAs($user);
    $role = Role::create(['name' => 'Super Admin', 'guard_name' => 'sanctum']);
    $user->assignRole($role);

    $this->getJson('/api/admin/site_settings')->assertOk();
});
