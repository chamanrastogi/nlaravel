<?php

declare(strict_types=1);

namespace App\Admin\Services\Activity;

use App\Admin\Models\AdminActivityLog;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;

final class ActivityLogService
{
    public function log(string $action, ?string $resource, ?Model $model = null, ?array $oldValues = null, ?array $newValues = null): AdminActivityLog
    {
        return AdminActivityLog::query()->create([
            'user_id' => $this->userId(),
            'action' => $action,
            'resource' => $resource,
            'model_type' => $model?->getMorphClass(),
            'model_id' => $model?->getKey(),
            'old_values' => $oldValues,
            'new_values' => $newValues,
            'ip_address' => request()->ip(),
            'user_agent' => request()->userAgent(),
        ]);
    }

    /**
     * @return Collection<int, AdminActivityLog>
     */
    public function latest(int $limit = 50): Collection
    {
        return AdminActivityLog::query()
            ->with('user')
            ->latest('id')
            ->limit($limit)
            ->get();
    }

    public function paginate(Request $request): LengthAwarePaginator
    {
        $query = AdminActivityLog::query()->with('user');

        if ($resource = $request->query('resource')) {
            $query->where('resource', $resource);
        }

        if ($action = $request->query('action')) {
            $query->where('action', $action);
        }

        return $query->latest('id')->paginate($request->integer('per_page', 25));
    }

    private function userId(): ?int
    {
        return auth(config('admin.guard', 'sanctum'))->id() ?? auth()->id();
    }
}
