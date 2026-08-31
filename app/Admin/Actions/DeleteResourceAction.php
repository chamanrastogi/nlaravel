<?php

declare(strict_types=1);

namespace App\Admin\Actions;

use App\Admin\DTOs\ResourceDefinition;
use App\Admin\Services\Activity\ActivityLogService;
use App\Admin\Services\Crud\CrudService;

final readonly class DeleteResourceAction
{
    public function __construct(
        private CrudService $crud,
        private ActivityLogService $activity,
    ) {}

    /**
     * Delete a resource. Returns the deletion type: "soft" or "hard".
     */
    public function execute(ResourceDefinition $resource, int|string $id): string
    {
        $model = $this->crud->show(request(), $resource, $id);
        $type = $resource->softDeletes ? 'soft' : 'hard';

        $this->crud->delete($resource, $id);

        $this->activity->log('delete', $resource->name, $model, $model->getAttributes(), null);

        return $type;
    }
}
