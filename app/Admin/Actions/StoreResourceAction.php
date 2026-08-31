<?php

declare(strict_types=1);

namespace App\Admin\Actions;

use App\Admin\DTOs\ResourceDefinition;
use App\Admin\Services\Activity\ActivityLogService;
use App\Admin\Services\Crud\CrudService;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;

/**
 * Encapsulates the write path of the generic CRUD engine: validation,
 * persistence, relationship syncing and activity logging. The controllers
 * stay thin — business logic lives here.
 */
final readonly class StoreResourceAction
{
    public function __construct(
        private CrudService $crud,
        private ActivityLogService $activity,
    ) {}

    public function execute(Request $request, ResourceDefinition $resource): Model
    {
        $model = $this->crud->store($request, $resource);

        $this->activity->log('create', $resource->name, $model, null, $model->getAttributes());

        return $model;
    }
}
