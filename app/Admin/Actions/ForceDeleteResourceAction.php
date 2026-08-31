<?php

declare(strict_types=1);

namespace App\Admin\Actions;

use App\Admin\DTOs\ResourceDefinition;
use App\Admin\Services\Activity\ActivityLogService;
use App\Admin\Services\Crud\CrudService;

final readonly class ForceDeleteResourceAction
{
    public function __construct(
        private CrudService $crud,
        private ActivityLogService $activity,
    ) {}

    public function execute(ResourceDefinition $resource, int|string $id): void
    {
        $this->crud->forceDelete($resource, $id);

        $this->activity->log('force_delete', $resource->name, null, null, ['id' => $id]);
    }
}
