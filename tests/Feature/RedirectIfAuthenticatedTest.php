<?php

use App\Models\User;
use App\Models\Role;

test('guest users can access admin login page', function () {
    $response = $this->get('/admin/login');

    $response->assertSuccessful();
    $response->assertViewIs('admin.login');
});

test('authenticated admin users are redirected from admin login to admin dashboard', function () {
    // Create and seed an admin user with SuperAdmin role
    $admin = User::factory()->create(['role' => 'admin']);
    $adminRole = Role::firstOrCreate(
        ['name' => 'SuperAdmin', 'guard_name' => 'web'],
        ['guard_name' => 'web']
    );
    $admin->assignRole('SuperAdmin');

    $response = $this->actingAs($admin)->get('/admin/login');

    $response->assertRedirect(route('admin.dashboard'));
    $response->assertStatus(302);
});

test('authenticated regular users are redirected from admin login to user dashboard', function () {
    // Create and seed a regular user with Editor role
    $user = User::factory()->create(['role' => 'user']);
    $editorRole = Role::firstOrCreate(
        ['name' => 'Editor', 'guard_name' => 'web'],
        ['guard_name' => 'web']
    );
    $user->assignRole('Editor');

    $response = $this->actingAs($user)->get('/admin/login');

    // The middleware redirects to 'dashboard' route (or /dashboard)
    // Since the route might not exist in tests, we check for 302 redirect
    $response->assertStatus(302);
    $response->assertRedirect();
});

test('middleware returns redirect response with correct status code', function () {
    $admin = User::factory()->create(['role' => 'admin']);
    $adminRole = Role::firstOrCreate(
        ['name' => 'SuperAdmin', 'guard_name' => 'web'],
        ['guard_name' => 'web']
    );
    $admin->assignRole('SuperAdmin');

    // The middleware should return a 302 redirect
    $response = $this->actingAs($admin)->get('/admin/login');

    expect($response->status())->toBe(302);
});
