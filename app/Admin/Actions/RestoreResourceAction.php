<?php

declare(strict_types=1);

namespace App\Admin\Actions;

use App\Admin\DTOs\ResourceDefinition;
use App\Admin\Services\Activity\ActivityLogService;
use App\Admin\Services\Crud\CrudService;

final readonly class RestoreResourceAction
{
    public function __construct(
        private CrudService $crud,
        private ActivityLogService $activity,
    ) {}

    public function execute(ResourceDefinition $resource, int|string $id): void
    {
        $this->crud->restore($resource, $id);

        $this->activity->log('restore', $resource->name, null, null, ['id' => $id]);
    }
}
