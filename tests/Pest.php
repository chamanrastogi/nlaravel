<?php

/*
|--------------------------------------------------------------------------
| Pest Configuration
|--------------------------------------------------------------------------
*/

use App\Models\User;
use Laravel\Sanctum\Sanctum;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

uses(TestCase::class)->in('Feature');
uses(TestCase::class)->in('Unit');

/**
 * Create a user and authenticate as a super admin, so it bypasses the
 * per-resource permission enforcement in tests that exercise the CRUD engine.
 */
function superAdminUser(): User
{
    $user = User::factory()->create();

    Sanctum::actingAs($user);

    $role = Role::findOrCreate('Super Admin', 'sanctum');
    $user->assignRole($role);

    return $user;
}
