<?php

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;

uses(RefreshDatabase::class);

beforeEach(function (): void {
    superAdminUser();
});

it('can list a resource with pagination', function (): void {
    \App\Models\SiteSetting::query()->create([
        'site_title' => 'My Site',
        'app_name' => 'App',
        'email' => 'site@example.com',
        'phone' => '123',
        'logo' => null,
        'favicon' => null,
    ]);

    $this->getJson('/api/admin/site_settings')
        ->assertOk()
        ->assertJsonPath('success', true)
        ->assertJsonStructure([
            'data', 'meta' => ['current_page', 'per_page', 'total'],
        ])
        ->assertJsonCount(1, 'data');
});

it('can create a resource', function (): void {
    $response = $this->postJson('/api/admin/site_settings', [
        'site_title' => 'My New Site',
        'app_name' => 'NewApp',
        'email' => 'new@example.com',
        'phone' => '555',
        'logo' => null,
        'favicon' => null,
    ]);

    $response->assertCreated()
        ->assertJsonPath('success', true)
        ->assertJsonPath('data.site_title', 'My New Site');

    $this->assertDatabaseHas('site_settings', ['site_title' => 'My New Site']);
});

it('validates required fields on create', function (): void {
    $this->postJson('/api/admin/site_settings', [
        'app_name' => 'Missing title',
    ])->assertUnprocessable()
        ->assertJsonValidationErrors('site_title');
});

it('can view a single resource', function (): void {
    $model = \App\Models\SiteSetting::query()->create([
        'site_title' => 'Single',
        'app_name' => 'A',
        'email' => 'single@example.com',
        'phone' => null,
        'logo' => null,
        'favicon' => null,
    ]);

    $this->getJson("/api/admin/site_settings/{$model->id}")
        ->assertOk()
        ->assertJsonPath('data.site_title', 'Single');
});

it('can update a resource', function (): void {
    $model = \App\Models\SiteSetting::query()->create([
        'site_title' => 'Old',
        'app_name' => 'A',
        'email' => 'old@example.com',
        'phone' => null,
        'logo' => null,
        'favicon' => null,
    ]);

    $this->putJson("/api/admin/site_settings/{$model->id}", [
        'site_title' => 'New Title',
        'app_name' => 'A',
        'email' => 'old@example.com',
        'phone' => null,
        'logo' => null,
        'favicon' => null,
    ])->assertOk()->assertJsonPath('data.site_title', 'New Title');

    $this->assertDatabaseHas('site_settings', ['site_title' => 'New Title']);
});

it('can delete a resource', function (): void {
    $model = \App\Models\SiteSetting::query()->create([
        'site_title' => 'To Delete',
        'app_name' => 'A',
        'email' => 'delete@example.com',
        'phone' => null,
        'logo' => null,
        'favicon' => null,
    ]);

    $this->deleteJson("/api/admin/site_settings/{$model->id}")->assertOk();

    $this->assertDatabaseMissing('site_settings', ['id' => $model->id]);
});

it('exports a resource as CSV', function (): void {
    \App\Models\SiteSetting::query()->create([
        'site_title' => 'Csv One',
        'app_name' => 'A',
        'email' => 'csv@example.com',
        'phone' => '1',
        'logo' => null,
        'favicon' => null,
    ]);

    $response = $this->get('/api/admin/site_settings/export')
        ->assertOk()
        ->assertHeader('Content-Type', 'text/csv; charset=utf-8');

    $content = $response->streamedContent();

    expect($content)->toContain('site_title');
    expect($content)->toContain('Csv One');
});
