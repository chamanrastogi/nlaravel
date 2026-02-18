<?php

namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use MongoDB\Laravel\Auth\User as Authenticatable;

class User extends Authenticatable implements MustVerifyEmail
{
    protected $connection = 'mongodb';
    use HasFactory,
        Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'username',
        'email',
        'password',
        'photo',
        'phone',
        'role',
        'status',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
    ];

    protected function name(): Attribute
    {
        return Attribute::make(
            get: fn (string $value) => ucfirst($value),
            set: fn (string $value) => strtolower($value),
        );
    }

    public static function getpermissionGroups()
    {
        $permission_groups = DB::table('permissions')->select('group_name')->groupBy('group_name')->get();

        return $permission_groups;
    }

    // End Method
    public static function getpermissionByGroupName($group_name)
    {

        $permissions = DB::table('permissions')
            ->select('name', 'id')
            ->where('group_name', $group_name)
            ->get();

        return $permissions;
    } // End Method

    public static function roleHasPermissions($role, $permissions)
    {

        $hasPermission = true;
        foreach ($permissions as $permission) {
            if (! $role->hasPermissionTo($permission->name)) {
                $hasPermission = false;
            }
        }

        return $hasPermission;
    } // End Method

    public function getRolesAttribute(): Collection
    {
        $roleIds = DB::connection('mongodb')
            ->table('model_has_roles')
            ->where('model_type', self::class)
            ->where('model_id', $this->getKey())
            ->pluck('role_id')
            ->map(fn ($id) => (string) $id)
            ->all();

        if (empty($roleIds)) {
            return collect();
        }

        return Role::query()->whereIn('id', $roleIds)->get();
    }

    public function assignRole($role): void
    {
        $roleId = is_numeric($role)
            ? (string) $role
            : (string) Role::query()->where('name', $role)->value('id');

        if (empty($roleId)) {
            return;
        }

        DB::connection('mongodb')->table('model_has_roles')->upsert(
            [[
                'role_id' => $roleId,
                'model_type' => self::class,
                'model_id' => (string) $this->getKey(),
            ]],
            ['role_id', 'model_type', 'model_id'],
            []
        );
    }

    /**
     * Sync the given roles with the user (clear then assign).
     * Accepts role ids, names, or Role models.
     *
     * @param  array|\Illuminate\Support\Collection  $roles
     * @return void
     */
    public function syncRoles($roles): void
    {
        $this->clearRoles();

        foreach ($roles as $role) {
            if ($role instanceof Role) {
                $this->assignRole($role->id);
                continue;
            }

            if (is_numeric($role)) {
                $this->assignRole((int) $role);
                continue;
            }

            $this->assignRole((string) $role);
        }
    }

    public function clearRoles(): void
    {
        DB::connection('mongodb')
            ->table('model_has_roles')
            ->where('model_type', self::class)
            ->where('model_id', (string) $this->getKey())
            ->delete();
    }

    public function hasPermissionTo(string $permission): bool
    {
        if ($this->role === 'admin' && (int) $this->getKey() === 1) {
            return true;
        }

        $permissionId = Permission::query()
            ->where('name', $permission)
            ->value('id');

        if ($permissionId === null) {
            return false;
        }

        $roleIds = DB::connection('mongodb')
            ->table('model_has_roles')
            ->where('model_type', self::class)
            ->where('model_id', (string) $this->getKey())
            ->pluck('role_id')
            ->map(fn ($id) => (string) $id)
            ->all();

        if (empty($roleIds)) {
            return false;
        }

        return DB::connection('mongodb')
            ->table('role_has_permissions')
            ->whereIn('role_id', $roleIds)
            ->where('permission_id', (string) $permissionId)
            ->exists();
    }
}
