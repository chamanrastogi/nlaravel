<?php

namespace App\Models;

use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use MongoDB\Laravel\Eloquent\Model;

class Role extends Model
{
    protected $connection = 'mongodb';

    protected $guarded = [];

    public function getPermissionsAttribute(): Collection
    {
        $permissionIds = DB::connection('mongodb')
            ->table('role_has_permissions')
            ->where('role_id', $this->id)
            ->pluck('permission_id')
            ->map(fn ($id) => (string) $id)
            ->all();

        if (empty($permissionIds)) {
            return collect();
        }

        return Permission::query()
            ->whereIn('id', $permissionIds)
            ->get();
    }

    public function hasPermissionTo(string $permissionName): bool
    {
        $permissionId = Permission::query()
            ->where('name', $permissionName)
            ->value('id');

        if ($permissionId === null) {
            return false;
        }

        return DB::connection('mongodb')
            ->table('role_has_permissions')
            ->where('role_id', (string) $this->id)
            ->where('permission_id', (string) $permissionId)
            ->exists();
    }

    public function syncPermissions(array $permissions): void
    {
        $resolvedIds = Permission::query()
            ->whereIn('id', $permissions)
            ->orWhereIn('name', $permissions)
            ->pluck('id')
            ->map(fn ($id) => (string) $id)
            ->unique()
            ->values()
            ->all();

        DB::connection('mongodb')
            ->table('role_has_permissions')
            ->where('role_id', (string) $this->id)
            ->delete();

        if (empty($resolvedIds)) {
            return;
        }

        $records = [];
        foreach ($resolvedIds as $permissionId) {
            $records[] = [
                'role_id' => (string) $this->id,
                'permission_id' => (string) $permissionId,
            ];
        }

        DB::connection('mongodb')
            ->table('role_has_permissions')
            ->insert($records);
    }
}
