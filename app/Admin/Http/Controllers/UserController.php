<?php

declare(strict_types=1);

namespace App\Admin\Http\Controllers;

use App\Admin\Actions\RolePermissionAction;
use App\Admin\Http\Requests\AssignRolesRequest;
use App\Admin\Http\Requests\UpdateUserStatusRequest;
use App\Admin\Services\Activity\ActivityLogService;
use App\Admin\Support\ApiResponse;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

final class UserController
{
    public function __construct(
        private readonly RolePermissionAction $rolePermissionAction,
        private readonly ActivityLogService $activity,
    ) {}

    public function index(Request $request): JsonResponse
    {
        $userClass = config('auth.providers.users.model', User::class);
        $query = $userClass::query()->with('roles')->when(
            $request->query('search'),
            fn ($q, $term) => $q->where('name', 'like', "%{$term}%")->orWhere('email', 'like', "%{$term}%"),
        );

        return ApiResponse::collection($query->paginate($request->integer('per_page', 20)));
    }

    public function updateRole(AssignRolesRequest $request, int $id): JsonResponse
    {
        $roles = $request->validated('roles');

        if ($roles !== null && $roles !== []) {
            $user = $this->rolePermissionAction->assignRolesToUser($this->userClass(), $id, $roles);

            return ApiResponse::success(['user' => $user, 'roles' => $user->getRoleNames()], 'User roles updated.');
        }

        $user = $this->userClass()::findOrFail($id);

        return ApiResponse::success(['user' => $user, 'roles' => $user->getRoleNames()], 'User roles updated.');
    }

    public function updateStatus(UpdateUserStatusRequest $request, int $id): JsonResponse
    {
        $user = $this->userClass()::findOrFail($id);
        $status = $request->validated('status');

        $user->update(['status' => $status]);

        $this->activity->log('status_change', 'users', $user, null, ['status' => $status]);

        return ApiResponse::success($user, 'User status updated.');
    }

    public function show(int $id): JsonResponse
    {
        $user = $this->userClass()::with('roles')->findOrFail($id);

        return ApiResponse::success($user);
    }

    private function userClass(): string
    {
        return config('auth.providers.users.model', User::class);
    }
}
