<?php

declare(strict_types=1);

namespace App\Admin\Actions;

use App\Admin\Services\Activity\ActivityLogService;
use App\Models\User;
use Illuminate\Validation\ValidationException;
use Spatie\Permission\Models\Role;

final readonly class RolePermissionAction
{
    public function __construct(
        private ActivityLogService $activity,
    ) {}

    /**
     * @param  array<int, string>  $roleNames
     */
    public function assignRolesToUser(User|string $userClass, int $id, array $roleNames): User
    {
        $class = is_string($userClass) ? $userClass : $userClass::class;
        $user = $class::findOrFail($id);

        if (! method_exists($user, 'assignRole') && ! method_exists($user, 'syncRoles')) {
            throw ValidationException::withMessages(['role' => 'User model does not support roles.']);
        }

        $names = array_map(
            fn (string $role) => is_numeric($role)
                ? (Role::findOrFail((int) $role)->name)
                : $role,
            $roleNames,
        );

        $user->syncRoles($names);

        $this->activity->log('role_changes', 'users', $user, null, ['roles' => $names]);

        return $user;
    }

    /**
     * @param  array<int, int>  $permissionIds
     */
    public function assignPermissionsToRole(int $roleId, array $permissionIds): Role
    {
        $role = Role::findOrFail($roleId);
        $role->syncPermissions($permissionIds);

        $this->activity->log('permission_changes', 'roles', $role, null, ['permission_ids' => $permissionIds]);

        return $role;
    }

    /**
     * @param  array<int, int>  $permissionIds
     */
    public function assignPermissionsToUser(User|string $userClass, int $id, array $permissionIds): User
    {
        $class = is_string($userClass) ? $userClass : $userClass::class;
        $user = $class::findOrFail($id);

        if (! method_exists($user, 'syncPermissions')) {
            throw ValidationException::withMessages(['permission' => 'User model does not support permissions.']);
        }

        $user->syncPermissions($permissionIds);

        $this->activity->log('permission_changes', 'users', $user, null, ['permission_ids' => $permissionIds]);

        return $user;
    }
}
