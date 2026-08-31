<?php

declare(strict_types=1);

namespace App\Admin\Services\Permission;

use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Contracts\Config\Repository;
use Illuminate\Database\Eloquent\Model;
use Spatie\Permission\Exceptions\PermissionDoesNotExist;

final class AdminAuthorizationService
{
    public function __construct(
        private readonly Repository $config,
    ) {}

    /**
     * The permission suffix mapped to each generic CRUD action.
     *
     * @var array<string, string>
     */
    private const ACTION_PERMISSIONS = [
        'index' => 'view',
        'show' => 'view',
        'store' => 'create',
        'update' => 'update',
        'destroy' => 'delete',
        'restore' => 'delete',
        'force-delete' => 'delete',
        'force_delete' => 'delete',
        'bulk-delete' => 'delete',
        'bulk-update' => 'update',
        'bulk-restore' => 'delete',
        'export' => 'export',
    ];

    private const GENERATED_ACTIONS = ['view', 'create', 'update', 'delete', 'export'];

    /**
     * Assert the current user may perform an action on a resource, or throw 403.
     *
     * @param  array<string, mixed>  $attributes
     */
    public function authorize(?Model $user, string $resource, string $action, array $attributes = []): void
    {
        if (! $this->enabled()) {
            return;
        }

        if ($user === null) {
            throw new AuthorizationException('Not authenticated.');
        }

        if ($this->isSuperAdmin($user)) {
            return;
        }

        if (! $this->checkPermission($user, $resource, $action, $attributes)) {
            throw new AuthorizationException("Missing permission [{$resource}.{$action}].");
        }
    }

    /**
     * Resolve the permission name for a resource + action, honouring custom
     * permission overrides configured per resource.
     */
    public function permission(string $resource, string $action): string
    {
        $action = self::ACTION_PERMISSIONS[$action] ?? $action;

        $overrides = (array) $this->config->get("admin.resources.{$resource}.permissions", []);

        if (isset($overrides[$action]) && is_string($overrides[$action])) {
            return $overrides[$action];
        }

        return "{$resource}.{$action}";
    }

    /**
     * Whether a user is considered a global super-admin (bypasses checks).
     */
    public function isSuperAdmin(Model $user): bool
    {
        $role = (string) $this->config->get('admin.permissions.super_admin_role', 'Super Admin');

        if (! method_exists($user, 'hasRole')) {
            return false;
        }

        return $user->hasRole($role);
    }

    private function enabled(): bool
    {
        return (bool) $this->config->get('admin.permissions.enforce_rbac', true);
    }

    /**
     * Check the user has the permission, resolving the correct guard.
     *
     * Missing permission records are treated as "not granted" rather than
     * throwing, so authorization stays purely allow-listed and never 500s.
     *
     * @param  array<string, mixed>  $attributes
     */
    private function checkPermission(Model $user, string $resource, string $action, array $attributes): bool
    {
        $permission = $this->permission($resource, $action);

        if ($this->usesSpatie($user)) {
            try {
                return (bool) $user->hasPermissionTo($permission, $this->guardName());
            } catch (PermissionDoesNotExist) {
                return false;
            }
        }

        try {
            return (bool) $user->can($permission);
        } catch (\Throwable) {
            return false;
        }
    }

    private function usesSpatie(Model $user): bool
    {
        return (bool) $this->config->get('admin.permissions.use_spatie', true)
            && method_exists($user, 'hasPermissionTo');
    }

    private function guardName(): string
    {
        return (string) $this->config->get('admin.permissions.guard_name', 'sanctum');
    }
}
