<?php

declare(strict_types=1);

namespace App\Admin\Services\Permission;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

final class PermissionService
{
    public function permissions(): Collection
    {
        return Permission::query()->orderBy('group_name')->get();
    }

    public function roles(): Collection
    {
        return Role::query()->with('permissions')->get();
    }

    /**
     * Generate CRUD permissions for a resource name.
     *
     * @return array<int, string>
     */
    public function generateForResource(string $resource): array
    {
        $actions = ['view', 'create', 'update', 'delete', 'export'];

        return array_map(static fn (string $action) => "{$resource}.{$action}", $actions);
    }

    /**
     * Ensure permissions for every resource exist, returning created names.
     *
     * @param  array<int, string>  $names
     * @return array<int, string>
     */
    public function ensurePermissions(array $names): array
    {
        $guard = config('admin.permissions.guard_name', 'web');
        $created = [];

        foreach ($names as $name) {
            $existing = Permission::query()->where('name', $name)->where('guard_name', $guard)->first();

            if ($existing !== null) {
                continue;
            }

            Permission::query()->create([
                'name' => $name,
                'guard_name' => $guard,
                'group_name' => (string) str($name)->before('.'),
            ]);

            $created[] = $name;
        }

        return $created;
    }

    public function hasRole(Model $model, string $role): bool
    {
        return method_exists($model, 'hasRole') && $model->hasRole($role);
    }

    /**
     * Assign all auto-generated permissions to a role.
     */
    public function assignAllToRole(Role $role): void
    {
        $role->syncPermissions(Permission::all());
    }

    /**
     * @return array<int, string>
     */
    public function resourceNames(): array
    {
        return array_values(DB::table('permissions')
            ->select('name')
            ->pluck('name')
            ->map(fn (string $name) => $name)
            ->filter(fn (string $name) => str_contains($name, '.'))
            ->map(fn (string $name) => (string) str($name)->before('.'))
            ->unique()
            ->toArray());
    }
}
