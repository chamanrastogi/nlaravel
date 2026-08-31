<?php

declare(strict_types=1);

namespace App\Admin\Services\Crud;

use App\Admin\DTOs\ResourceDefinition;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

/**
 * Resolves a concrete Eloquent model instance/query for a resource definition.
 * It reuses existing models when present, otherwise builds an anonymous model
 * bound to the resource table.
 */
final class ModelResolver
{
    /**
     * @var array<string, class-string<Model>>
     */
    private array $anonymousModels = [];

    public function model(ResourceDefinition $resource): Model
    {
        $class = $resource->model;

        if (class_exists($class)) {
            $model = new $class;

            return $this->ensureTable($model, $resource);
        }

        return $this->anonymousModel($resource);
    }

    public function query(ResourceDefinition $resource): Builder
    {
        return $this->model($resource)->newQuery();
    }

    public function findOrFail(ResourceDefinition $resource, int|string $id): Model
    {
        return $this->query($resource)->findOrFail($id);
    }

    private function anonymousModel(ResourceDefinition $resource): Model
    {
        $class = $this->anonymousModels[$resource->name] ?? null;

        if ($class === null) {
            $table = $resource->table;

            $model = new class($table) extends Model
            {
                protected $guarded = [];

                public function __construct(string $table)
                {
                    $this->table = $table;

                    parent::__construct();
                }
            };

            $class = $model::class;
            $this->anonymousModels[$resource->name] = $class;
        }

        return new $class($resource->table);
    }

    private function ensureTable(Model $model, ResourceDefinition $resource): Model
    {
        if ($model->getTable() !== $resource->table) {
            $model->setTable($resource->table);
        }

        return $model;
    }
}
