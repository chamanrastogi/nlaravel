<?php

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;

uses(RefreshDatabase::class);

it('requires authentication for admin endpoints', function (): void {
    $this->getJson('/api/admin/modules')->assertUnauthorized();
});

it('allows an authenticated user to view the config', function (): void {
    Sanctum::actingAs(User::factory()->create());

    $this->getJson('/api/admin/config')
        ->assertOk()
        ->assertJsonPath('success', true)
        ->assertJsonStructure(['data' => ['prefix', 'api_prefix', 'pagination']]);
});

it('returns a dashboard summary', function (): void {
    Sanctum::actingAs(User::factory()->create());

    $this->getJson('/api/admin/dashboard')
        ->assertOk()
        ->assertJsonPath('success', true)
        ->assertJsonStructure([
            'data' => [
                'resources',
                'totals' => ['users', 'roles', 'permissions', 'modules'],
                'recent_activity',
            ],
        ]);
});

it('lists detected admin modules', function (): void {
    Sanctum::actingAs(User::factory()->create());

    $response = $this->getJson('/api/admin/modules')->assertOk();

    expect($response->json('success'))->toBeTrue()
        ->and($response->json('data'))->toBeArray();

    $names = collect($response->json('data'))->pluck('name');
    expect($names->toArray())->toBeArray();
});

it('returns resource metadata for a module', function (): void {
    Sanctum::actingAs(User::factory()->create());

    $this->getJson('/api/admin/modules/users')
        ->assertOk()
        ->assertJsonPath('success', true)
        ->assertJsonStructure([
            'data' => ['name', 'label', 'table', 'model', 'fields', 'relationships'],
        ]);
});

it('returns 404 for an unknown module', function (): void {
    Sanctum::actingAs(User::factory()->create());

    $this->getJson('/api/admin/modules/nope')->assertNotFound();
});

it('returns fields metadata for a module', function (): void {
    Sanctum::actingAs(User::factory()->create());

    $this->getJson('/api/admin/modules/site_settings/fields')
        ->assertOk()
        ->assertJsonCount(7, 'data');
});
