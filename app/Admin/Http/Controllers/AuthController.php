<?php

declare(strict_types=1);

namespace App\Admin\Http\Controllers;

use App\Admin\Actions\LoginAction;
use App\Admin\Http\Requests\LoginRequest;
use App\Admin\Services\Activity\ActivityLogService;
use App\Admin\Support\ApiResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

final class AuthController
{
    public function __construct(
        private readonly LoginAction $loginAction,
        private readonly ActivityLogService $activity,
    ) {}

    public function login(LoginRequest $request): JsonResponse
    {
        $result = $this->loginAction->execute($request);

        return ApiResponse::success($result, 'Authenticated.');
    }

    public function logout(Request $request): JsonResponse
    {
        $user = $request->user();

        if ($user && method_exists($user, 'currentAccessToken') && $user->currentAccessToken()) {
            $user->currentAccessToken()->delete();
        }

        $this->activity->log('logout', 'auth', $user);

        return ApiResponse::success(null, 'Logged out.');
    }
}
