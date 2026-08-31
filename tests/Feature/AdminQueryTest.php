<?php

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;

uses(RefreshDatabase::class);

beforeEach(function (): void {
    superAdminUser();
});

function makeSettings(int $count = 5): void
{
    foreach (range(1, $count) as $i) {
        \App\Models\SiteSetting::query()->create([
            'site_title' => "Site {$i}",
            'app_name' => "App {$i}",
            'email' => "site{$i}@example.com",
            'phone' => "555-000{$i}",
            'logo' => null,
            'favicon' => null,
        ]);
    }
}

function filterableSettings(): void
{
    config([
        'admin.resource_overrides.site_settings' => [
            'filterable' => ['id', 'site_title', 'email', 'app_name'],
        ],
    ]);
}

it('filters results using search', function (): void {
    makeSettings(3);

    $this->getJson('/api/admin/site_settings?search=Site%202')
        ->assertOk()
        ->assertJsonCount(1, 'data')
        ->assertJsonPath('data.0.site_title', 'Site 2');
});

it('sorts results by a configured sortable column', function (): void {
    makeSettings(3);

    $response = $this->getJson('/api/admin/site_settings?sort=site_title&direction=desc')->assertOk();

    $titles = collect($response->json('data'))->pluck('site_title')->values();
    expect($titles->first())->toBe('Site 3');
});

it('ignores unknown sort columns', function (): void {
    makeSettings(2);

    $this->getJson('/api/admin/site_settings?sort=nonexistent_column')
        ->assertOk();
});

it('respects pagination per_page and caps at max', function (): void {
    makeSettings(30);

    $this->getJson('/api/admin/site_settings?per_page=5')
        ->assertOk()
        ->assertJsonPath('meta.per_page', 5)
        ->assertJsonCount(5, 'data');
});

it('clamps per_page to the configured maximum', function (): void {
    makeSettings(150);

    $this->getJson('/api/admin/site_settings?per_page=999')
        ->assertOk()
        ->assertJsonPath('meta.per_page', 100);
});

it('applies operator filters with the gte operator', function (): void {
    filterableSettings();
    makeSettings(3);

    $this->getJson('/api/admin/site_settings?filter[id][gte]=2')
        ->assertOk()
        ->assertJsonCount(2, 'data');
});

it('applies operator filters with the ne operator', function (): void {
    filterableSettings();
    makeSettings(3);

    $this->getJson('/api/admin/site_settings?filter[id][ne]=2')
        ->assertOk()
        ->assertJsonCount(2, 'data');
});

it('applies operator filters with the like operator', function (): void {
    filterableSettings();
    makeSettings(3);

    $this->getJson('/api/admin/site_settings?filter[site_title][like]=Site%202')
        ->assertOk()
        ->assertJsonCount(1, 'data')
        ->assertJsonPath('data.0.site_title', 'Site 2');
});

it('applies plain array filters as whereIn', function (): void {
    filterableSettings();
    makeSettings(4);

    $this->getJson('/api/admin/site_settings?filter[id][]=1&filter[id][]=3')
        ->assertOk()
        ->assertJsonCount(2, 'data');
});

it('ignores unknown operator filters', function (): void {
    filterableSettings();
    makeSettings(3);

    $this->getJson('/api/admin/site_settings?filter[id][bogus]=1')
        ->assertOk()
        ->assertJsonCount(3, 'data');
});
