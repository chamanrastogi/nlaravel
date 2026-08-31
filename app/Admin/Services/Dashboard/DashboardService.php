<?php

declare(strict_types=1);

namespace App\Admin\Services\Dashboard;

use App\Admin\Models\AdminActivityLog;
use App\Admin\Services\Activity\ActivityLogService;
use App\Admin\Support\ResourceRegistry;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

final class DashboardService
{
    public function __construct(
        private readonly ResourceRegistry $registry,
        private readonly ActivityLogService $activity,
    ) {}

    /**
     * @return array<string, mixed>
     */
    public function summary(): array
    {
        return [
            'resources' => $this->resourceCounts(),
            'totals' => [
                'users' => $this->countModel($this->userClass()),
                'roles' => $this->countModel(Role::class),
                'permissions' => $this->countModel(Permission::class),
                'modules' => count($this->registry->all()),
            ],
            'recent_activity' => $this->activity->latest(10)->map(
                static fn (AdminActivityLog $log) => [
                    'id' => $log->getKey(),
                    'user' => $log->user?->name,
                    'action' => $log->action,
                    'resource' => $log->resource,
                    'created_at' => $log->created_at,
                ],
            )->values(),
        ];
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    private function resourceCounts(): array
    {
        $counts = [];

        foreach ($this->registry->all() as $resource) {
            $counts[] = [
                'name' => $resource->name,
                'label' => $resource->label,
                'count' => DB::table($resource->table)
                    ->when($resource->softDeletes, fn ($q) => $q->whereNull('deleted_at'))
                    ->count(),
            ];
        }

        return $counts;
    }

    private function countModel(string $class): int
    {
        return (int) $class::query()->count();
    }

    private function userClass(): string
    {
        return (string) config('auth.providers.users.model', User::class);
    }
}
