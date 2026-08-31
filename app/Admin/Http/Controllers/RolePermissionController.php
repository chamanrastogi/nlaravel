<?php

declare(strict_types=1);

namespace App\Admin\Http\Controllers;

use App\Admin\Actions\RolePermissionAction;
use App\Admin\Http\Requests\AssignPermissionsRequest;
use App\Admin\Http\Requests\AssignRolesRequest;
use App\Admin\Http\Requests\StorePermissionRequest;
use App\Admin\Http\Requests\StoreRoleRequest;
use App\Admin\Http\Requests\UpdateRoleRequest;
use App\Admin\Services\Activity\ActivityLogService;
use App\Admin\Services\Permission\PermissionService;
use App\Admin\Support\ApiResponse;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

final class RolePermissionController
{
    public function __construct(
        private readonly PermissionService $factory,
        private readonly RolePermissionAction $rolePermissionAction,
        private readonly ActivityLogService $activity,
    ) {}

    public function roles(): JsonResponse
    {
        return ApiResponse::success($this->factory->roles());
    }

    public function permissions(): JsonResponse
    {
        return ApiResponse::success($this->factory->permissions());
    }

    public function storeRole(StoreRoleRequest $request): JsonResponse
    {
        $validated = $request->validated();

        $role = Role::create([
            'name' => $validated['name'],
            'guard_name' => $validated['guard_name'] ?? config('admin.permissions.guard_name', 'web'),
        ]);

        $this->activity->log('role_changes', 'roles', $role, null, ['action' => 'create']);

        return ApiResponse::success($role, 'Role created.', 201);
    }

    public function updateRole(UpdateRoleRequest $request, int $id): JsonResponse
    {
        $role = Role::findOrFail($id);

        $role->update(['name' => $request->validated('name')]);

        $this->activity->log('role_changes', 'roles', $role, null, ['action' => 'update']);

        return ApiResponse::success($role, 'Role updated.');
    }

    public function deleteRole(int $id): JsonResponse
    {
        $role = Role::findOrFail($id);
        $role->delete();

        $this->activity->log('role_changes', 'roles', null, null, ['action' => 'delete', 'id' => $id]);

        return ApiResponse::success(null, 'Role deleted.');
    }

    public function storePermission(StorePermissionRequest $request): JsonResponse
    {
        $validated = $request->validated();

        $permission = Permission::create([
            'name' => $validated['name'],
            'group_name' => $validated['group_name'] ?? 'general',
            'guard_name' => $validated['guard_name'] ?? config('admin.permissions.guard_name', 'web'),
        ]);

        $this->activity->log('permission_changes', 'permissions', $permission, null, ['action' => 'create']);

        return ApiResponse::success($permission, 'Permission created.', 201);
    }

    public function assignRolePermissions(AssignPermissionsRequest $request, int $id): JsonResponse
    {
        $role = $this->rolePermissionAction->assignPermissionsToRole($id, $request->validated('permission_ids'));

        return ApiResponse::success($role->load('permissions'), 'Role permissions updated.');
    }

    public function assignRoleToUser(AssignRolesRequest $request, int $id): JsonResponse
    {
        $user = $this->rolePermissionAction->assignRolesToUser($this->userClass(), $id, $request->validated('roles'));

        return ApiResponse::success(['user_id' => $user->getKey(), 'roles' => $user->getRoleNames()], 'User roles updated.');
    }

    public function assignPermissionsToUser(AssignPermissionsRequest $request, int $id): JsonResponse
    {
        $user = $this->rolePermissionAction->assignPermissionsToUser($this->userClass(), $id, $request->validated('permission_ids'));

        return ApiResponse::success(['user_id' => $user->getKey(), 'permissions' => $user->getAllPermissions()], 'User permissions updated.');
    }

    private function userClass(): string
    {
        return config('auth.providers.users.model', User::class);
    }
}
