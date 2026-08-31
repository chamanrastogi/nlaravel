<?php

declare(strict_types=1);

namespace App\Admin\Http\Controllers;

use App\Admin\Services\Activity\ActivityLogService;
use App\Admin\Services\Dashboard\DashboardService;
use App\Admin\Services\Menu\MenuService;
use App\Admin\Services\Module\ModuleService;
use App\Admin\Support\ApiResponse;
use Illuminate\Http\JsonResponse;

final class AdminController
{
    public function __construct(
        private readonly ModuleService $modules,
        private readonly MenuService $menu,
        private readonly ActivityLogService $activity,
        private readonly DashboardService $dashboard,
    ) {}

    public function config(): JsonResponse
    {
        return ApiResponse::success($this->modules->config());
    }

    public function modules(): JsonResponse
    {
        return ApiResponse::success($this->modules->modules());
    }

    public function module(string $module): JsonResponse
    {
        return ApiResponse::success($this->modules->module($module));
    }

    public function moduleFields(string $module): JsonResponse
    {
        return ApiResponse::success($this->modules->fields($module));
    }

    public function moduleRelationships(string $module): JsonResponse
    {
        return ApiResponse::success($this->modules->relationships($module));
    }

    public function modulePermissions(string $module): JsonResponse
    {
        return ApiResponse::success($this->modules->permissions($module));
    }

    public function menu(): JsonResponse
    {
        $menu = $this->menu->menu();

        if ($menu->isEmpty()) {
            return ApiResponse::success($this->menu->generatedMenu());
        }

        return ApiResponse::success($menu);
    }

    public function activityLogs(): JsonResponse
    {
        return ApiResponse::success($this->activity->paginate(request()));
    }

    public function dashboard(): JsonResponse
    {
        return ApiResponse::success($this->dashboard->summary());
    }
}
