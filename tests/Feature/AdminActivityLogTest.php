<?php

use App\Admin\Models\AdminActivityLog;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;

uses(RefreshDatabase::class);

beforeEach(function (): void {
    superAdminUser();
});

it('logs create actions when a resource is created', function (): void {
    $this->postJson('/api/admin/site_settings', [
        'site_title' => 'Log me',
        'app_name' => 'A',
        'email' => 'log@example.com',
        'phone' => '1',
        'logo' => null,
        'favicon' => null,
    ])->assertCreated();

    $this->assertDatabaseHas('admin_activity_logs', [
        'action' => 'create',
        'resource' => 'site_settings',
    ]);
});

it('logs delete actions when a resource is deleted', function (): void {
    $model = \App\Models\SiteSetting::query()->create([
        'site_title' => 'Gone',
        'app_name' => 'A',
        'email' => 'gone@example.com',
        'phone' => null,
        'logo' => null,
        'favicon' => null,
    ]);

    $this->deleteJson("/api/admin/site_settings/{$model->id}")->assertOk();

    expect(AdminActivityLog::query()->where('action', 'delete')->where('resource', 'site_settings')->exists())->toBeTrue();
});

it('returns paginated activity logs', function (): void {
    AdminActivityLog::query()->create([
        'user_id' => 1,
        'action' => 'create',
        'resource' => 'site_settings',
        'created_at' => now(),
    ]);

    $this->getJson('/api/admin/activity-logs')
        ->assertOk()
        ->assertJsonPath('success', true);
});

it('filters activity logs by resource', function (): void {
    AdminActivityLog::query()->create(['user_id' => 1, 'action' => 'create', 'resource' => 'users', 'created_at' => now()]);
    AdminActivityLog::query()->create(['user_id' => 1, 'action' => 'delete', 'resource' => 'roles', 'created_at' => now()]);

    $payload = $this->getJson('/api/admin/activity-logs?resource=users')->assertOk()->json();

    $logs = $payload['data']['data'] ?? $payload['data'];
    expect(collect($logs)->pluck('resource')->unique()->toArray())->toBe(['users']);
});

it('logs role and permission changes', function (): void {
    $role = \Spatie\Permission\Models\Role::create(['name' => 'Auditor', 'guard_name' => 'sanctum']);
    $permission = \Spatie\Permission\Models\Permission::create(['name' => 'users.view', 'guard_name' => 'sanctum', 'group_name' => 'users']);

    $this->postJson("/api/admin/roles/{$role->id}/permissions", ['permission_ids' => [$permission->id]])->assertOk();

    expect(AdminActivityLog::query()->where('action', 'permission_changes')->where('resource', 'roles')->exists())->toBeTrue();
});
