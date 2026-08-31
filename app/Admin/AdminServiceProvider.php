<?php

declare(strict_types=1);

namespace App\Admin;

use App\Admin\Console\Commands\AnalyzeDatabaseCommand;
use App\Admin\Console\Commands\InstallAdminCommand;
use App\Admin\Console\Commands\SyncAdminCommand;
use App\Admin\Http\Controllers\AdminController;
use App\Admin\Http\Controllers\AuthController;
use App\Admin\Http\Controllers\CrudController;
use App\Admin\Http\Controllers\MediaController;
use App\Admin\Http\Controllers\RolePermissionController;
use App\Admin\Http\Controllers\UserController;
use App\Admin\Http\Middleware\AuthorizeAdminResource;
use App\Admin\Services\Dashboard\DashboardService;
use App\Admin\Services\Permission\AdminAuthorizationService;
use App\Admin\Support\DatabaseSchemaAnalyzer;
use App\Admin\Support\FieldTypeMapper;
use App\Admin\Support\ModelMetadataResolver;
use App\Admin\Support\ResourceDefinitionBuilder;
use App\Admin\Support\ResourceRegistry;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\ServiceProvider;

final class AdminServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->mergeConfigFrom(__DIR__.'/../../config/admin.php', 'admin');

        $this->app->singleton(DatabaseSchemaAnalyzer::class);
        $this->app->singleton(FieldTypeMapper::class);
        $this->app->singleton(ModelMetadataResolver::class);
        $this->app->singleton(ResourceDefinitionBuilder::class, function ($app) {
            return new ResourceDefinitionBuilder(
                $app->make(FieldTypeMapper::class),
                $app->make(ModelMetadataResolver::class),
            );
        });
        $this->app->singleton(ResourceRegistry::class);
        $this->app->singleton(AdminAuthorizationService::class);
        $this->app->singleton(DashboardService::class);
    }

    public function boot(): void
    {
        $this->publishes([
            __DIR__.'/../../config/admin.php' => config_path('admin.php'),
        ], 'admin-config');

        $this->publishes([
            __DIR__.'/../../database/migrations' => database_path('migrations'),
        ], 'admin-migrations');

        if ($this->app->runningInConsole()) {
            $this->commands([
                AnalyzeDatabaseCommand::class,
                InstallAdminCommand::class,
                SyncAdminCommand::class,
            ]);
        }

        $this->registerMiddleware();
        $this->registerRoutes();
    }

    private function registerMiddleware(): void
    {
        Route::aliasMiddleware('admin.authorize', AuthorizeAdminResource::class);
    }

    private function registerRoutes(): void
    {
        if (! config('admin.enable_routes', true)) {
            return;
        }

        $apiPrefix = config('admin.api_prefix', 'api/admin');

        Route::prefix($apiPrefix)
            ->middleware(config('admin.middleware', ['api', 'auth:sanctum']))
            ->group(function (): void {
                // Public: login (bypasses auth, throttled separately).
                Route::post('auth/login', [AuthController::class, 'login'])
                    ->withoutMiddleware(['auth:sanctum'])
                    ->middleware('throttle:5,1');

                // Protected metadata + RBAC + media (no per-resource permission).
                Route::get('config', [AdminController::class, 'config'])->middleware('throttle:60,1');
                Route::get('dashboard', [AdminController::class, 'dashboard'])->middleware('throttle:60,1');
                Route::get('modules', [AdminController::class, 'modules'])->middleware('throttle:60,1');
                Route::get('modules/{module}', [AdminController::class, 'module'])->middleware('throttle:60,1');
                Route::get('modules/{module}/fields', [AdminController::class, 'moduleFields'])->middleware('throttle:60,1');
                Route::get('modules/{module}/relationships', [AdminController::class, 'moduleRelationships'])->middleware('throttle:60,1');
                Route::get('modules/{module}/permissions', [AdminController::class, 'modulePermissions'])->middleware('throttle:60,1');
                Route::get('menu', [AdminController::class, 'menu'])->middleware('throttle:60,1');
                Route::get('activity-logs', [AdminController::class, 'activityLogs'])->middleware('throttle:60,1');

                Route::post('auth/logout', [AuthController::class, 'logout'])->middleware('throttle:60,1');

                Route::get('roles', [RolePermissionController::class, 'roles'])->middleware('throttle:60,1');
                Route::get('permissions', [RolePermissionController::class, 'permissions'])->middleware('throttle:60,1');
                Route::post('roles', [RolePermissionController::class, 'storeRole'])->middleware('throttle:60,1');
                Route::put('roles/{id}', [RolePermissionController::class, 'updateRole'])->middleware('throttle:60,1');
                Route::delete('roles/{id}', [RolePermissionController::class, 'deleteRole'])->middleware('throttle:60,1');
                Route::post('permissions', [RolePermissionController::class, 'storePermission'])->middleware('throttle:60,1');
                Route::post('roles/{id}/permissions', [RolePermissionController::class, 'assignRolePermissions'])->middleware('throttle:60,1');
                Route::post('users/{id}/roles', [RolePermissionController::class, 'assignRoleToUser'])->middleware('throttle:60,1');
                Route::post('users/{id}/permissions', [RolePermissionController::class, 'assignPermissionsToUser'])->middleware('throttle:60,1');

                Route::get('users', [UserController::class, 'index'])->middleware('throttle:60,1');
                Route::get('users/{id}', [UserController::class, 'show'])->middleware('throttle:60,1');
                Route::put('users/{id}/roles', [UserController::class, 'updateRole'])->middleware('throttle:60,1');
                Route::put('users/{id}/status', [UserController::class, 'updateStatus'])->middleware('throttle:60,1');

                Route::post('media', [MediaController::class, 'upload'])->middleware('throttle:60,1');
                Route::post('media/image', [MediaController::class, 'uploadImage'])->middleware('throttle:60,1');

                // Generic CRUD. Each route carries the enforcement action.
                Route::get('{resource}', [CrudController::class, 'index'])->middleware(['admin.authorize:index', 'throttle:60,1']);
                Route::get('{resource}/export', [CrudController::class, 'export'])->middleware(['admin.authorize:export', 'throttle:60,1']);
                Route::post('{resource}', [CrudController::class, 'store'])->middleware(['admin.authorize:store', 'throttle:60,1']);
                Route::post('{resource}/bulk-delete', [CrudController::class, 'bulkDelete'])->middleware(['admin.authorize:bulk-delete', 'throttle:60,1']);
                Route::post('{resource}/bulk-restore', [CrudController::class, 'bulkRestore'])->middleware(['admin.authorize:bulk-restore', 'throttle:60,1']);
                Route::post('{resource}/bulk-update', [CrudController::class, 'bulkUpdate'])->middleware(['admin.authorize:bulk-update', 'throttle:60,1']);
                Route::get('{resource}/{id}', [CrudController::class, 'show'])->middleware(['admin.authorize:show', 'throttle:60,1']);
                Route::put('{resource}/{id}', [CrudController::class, 'update'])->middleware(['admin.authorize:update', 'throttle:60,1']);
                Route::patch('{resource}/{id}', [CrudController::class, 'update'])->middleware(['admin.authorize:update', 'throttle:60,1']);
                Route::delete('{resource}/{id}', [CrudController::class, 'destroy'])->middleware(['admin.authorize:destroy', 'throttle:60,1']);
                Route::post('{resource}/{id}/restore', [CrudController::class, 'restore'])->middleware(['admin.authorize:restore', 'throttle:60,1']);
                Route::post('{resource}/{id}/force-delete', [CrudController::class, 'forceDelete'])->middleware(['admin.authorize:force-delete', 'throttle:60,1']);
            });
    }
}
