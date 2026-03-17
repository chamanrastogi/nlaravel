<?php

use App\Models\SiteSetting;
use App\Models\User;

it('keeps the current admin authenticated when creating a user', function () {
    $admin = User::factory()->create([
        'role' => 'admin',
    ]);

    $this->actingAs($admin)
        ->post(route('admin.user_store'), [
            'name' => 'Agent Smith',
            'email' => 'agent@example.com',
            'password' => 'password',
            'password_confirmation' => 'password',
        ])
        ->assertRedirect(route('admin.users'));

    $this->assertAuthenticatedAs($admin);

    $createdUser = User::query()->where('email', 'agent@example.com')->first();

    expect($createdUser)->not->toBeNull();
    expect($createdUser->role)->toBe('employee');
});

it('validates site setting api updates', function () {
    $siteSetting = SiteSetting::query()->create([
        'site_title' => 'Test',
        'app_name' => 'App',
    ]);

    $this->putJson(route('site_settings.update', $siteSetting), [
        'email' => 'not-an-email',
    ])->assertUnprocessable();
});
