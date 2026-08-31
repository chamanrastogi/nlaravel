<?php

declare(strict_types=1);

namespace App\Admin\Actions;

use App\Admin\DTOs\ResourceDefinition;
use App\Admin\Services\Activity\ActivityLogService;
use App\Admin\Services\Crud\CrudService;

final readonly class BulkAction
{
    public function __construct(
        private CrudService $crud,
        private ActivityLogService $activity,
    ) {}

    /**
     * @param  array<int|string>  $ids
     */
    public function delete(ResourceDefinition $resource, array $ids): int
    {
        $count = $this->crud->bulkDelete($resource, $ids);

        $this->activity->log('delete', $resource->name, null, null, ['ids' => $ids]);

        return $count;
    }

    /**
     * @param  array<int|string>  $ids
     */
    public function restore(ResourceDefinition $resource, array $ids): int
    {
        $count = $this->crud->bulkRestore($resource, $ids);

        $this->activity->log('restore', $resource->name, null, null, ['ids' => $ids]);

        return $count;
    }

    /**
     * @param  array<int|string>  $ids
     * @param  array<string, mixed>  $payload
     */
    public function update(ResourceDefinition $resource, array $ids, array $payload): int
    {
        $count = $this->crud->bulkUpdate($resource, $ids, $payload);

        $this->activity->log('update', $resource->name, null, null, ['ids' => $ids, 'data' => $payload]);

        return $count;
    }
}
