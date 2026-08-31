<?php

declare(strict_types=1);

namespace App\Admin\Services\Module;

use App\Admin\DTOs\ResourceDefinition;
use App\Admin\Support\ResourceRegistry;

/**
 * Serves the metadata needed by any frontend to render tables, forms, filters
 * and relationship pickers for every admin resource.
 */
final class ModuleService
{
    public function __construct(
        private readonly ResourceRegistry $registry,
    ) {}

    /**
     * @return array<int, array<string, mixed>>
     */
    public function modules(): array
    {
        return array_values(array_map(
            fn (ResourceDefinition $r) => $this->summarize($r),
            $this->visible($this->registry->all()),
        ));
    }

    /**
     * @return array<string, mixed>
     */
    public function module(string $name): array
    {
        $resource = $this->registry->find($name);

        return $this->full($resource);
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    public function fields(string $name): array
    {
        $resource = $this->registry->find($name);

        return array_map(
            static fn ($field) => $field->toArray(),
            $resource->fields,
        );
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    public function relationships(string $name): array
    {
        $resource = $this->registry->find($name);

        return array_map(
            static fn ($relationship) => $relationship->toArray(),
            $resource->relationships,
        );
    }

    /**
     * @return array<int, string>
     */
    public function permissions(string $name): array
    {
        $resource = $this->registry->find($name);

        return [
            "{$resource->name}.view",
            "{$resource->name}.create",
            "{$resource->name}.update",
            "{$resource->name}.delete",
            "{$resource->name}.export",
        ];
    }

    /**
     * @return array<string, mixed>
     */
    public function config(): array
    {
        return [
            'prefix' => config('admin.prefix', 'admin'),
            'api_prefix' => config('admin.api_prefix', 'api/admin'),
            'pagination' => config('admin.pagination', ['default' => 20, 'max' => 100]),
            'media' => config('admin.media', []),
        ];
    }

    /**
     * @param  array<string, ResourceDefinition>  $resources
     * @return array<string, ResourceDefinition>
     */
    private function visible(array $resources): array
    {
        return array_filter($resources, static fn (ResourceDefinition $r) => ! $r->hidden);
    }

    /**
     * @return array<string, mixed>
     */
    private function summarize(ResourceDefinition $resource): array
    {
        return [
            'name' => $resource->name,
            'label' => $resource->label,
            'singular' => $resource->singular,
            'table' => $resource->table,
            'model' => $resource->model,
            'primary_key' => $resource->primaryKey,
            'per_page' => $resource->perPage,
            'soft_deletes' => $resource->softDeletes,
            'timestamps' => $resource->timestamps,
            'searchable' => $resource->searchable,
            'sortable' => $resource->sortable,
            'filterable' => $resource->filterable,
            'field_count' => count($resource->fields),
            'relationship_count' => count($resource->relationships),
        ];
    }

    /**
     * @return array<string, mixed>
     */
    private function full(ResourceDefinition $resource): array
    {
        return array_merge($this->summarize($resource), [
            'fields' => array_map(static fn ($f) => $f->toArray(), $resource->fields),
            'relationships' => array_map(static fn ($r) => $r->toArray(), $resource->relationships),
            'permissions' => $this->permissions($resource->name),
        ]);
    }
}
