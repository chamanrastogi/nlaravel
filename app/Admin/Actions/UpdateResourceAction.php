<?php

declare(strict_types=1);

namespace App\Admin\Actions;

use App\Admin\DTOs\ResourceDefinition;
use App\Admin\Services\Activity\ActivityLogService;
use App\Admin\Services\Crud\CrudService;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;

final readonly class UpdateResourceAction
{
    public function __construct(
        private CrudService $crud,
        private ActivityLogService $activity,
    ) {}

    public function execute(Request $request, ResourceDefinition $resource, int|string $id): Model
    {
        $before = $this->crud->show($request, $resource, $id);
        $oldValues = $before->getAttributes();

        $model = $this->crud->update($request, $resource, $id);

        $this->activity->log('update', $resource->name, $model, $oldValues, $model->getAttributes());

        return $model;
    }
}
