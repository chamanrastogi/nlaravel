<?php

declare(strict_types=1);

namespace App\Admin\Support;

use App\Admin\Contracts\AdminResource;
use App\Admin\DTOs\ResourceDefinition;
use App\Admin\Exceptions\AdminResourceNotFound;
use Illuminate\Contracts\Config\Repository;
use Illuminate\Support\Str;

/**
 * Resolves and caches all admin resources from the live database, applying
 * exclusions and manual override definitions.
 */
final class ResourceRegistry
{
    /**
     * @var array<string, ResourceDefinition>|null
     */
    private ?array $resources = null;

    public function __construct(
        private readonly DatabaseSchemaAnalyzer $schemaAnalyzer,
        private readonly ResourceDefinitionBuilder $builder,
        private readonly Repository $config,
    ) {}

    /**
     * @return array<string, ResourceDefinition>
     */
    public function all(): array
    {
        if ($this->resources !== null) {
            return $this->resources;
        }

        $excluded = (array) $this->config->get('admin.excluded_tables', []);
        $resources = [];

        foreach ($this->schemaAnalyzer->tables() as $table) {
            $definition = $this->builder->build($table, $excluded);

            if ($definition === null) {
                continue;
            }

            $resources[$definition->name] = $this->applyOverrides($definition);
        }

        $resources = $this->addDeclaredResources($resources);

        return $this->resources = $resources;
    }

    public function has(string $resource): bool
    {
        return isset($this->all()[$resource]);
    }

    public function find(string $resource): ResourceDefinition
    {
        return $this->all()[$resource]
            ?? throw new AdminResourceNotFound($resource);
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    public function toArray(): array
    {
        return array_map(
            static fn (ResourceDefinition $d) => $d->toArray(),
            array_values($this->all()),
        );
    }

    public function clear(): void
    {
        $this->resources = null;
    }

    private function applyOverrides(ResourceDefinition $definition): ResourceDefinition
    {
        $overrides = $this->requestedOverrides($definition);

        if ($overrides === null) {
            return $definition;
        }

        return $definition->merge($overrides);
    }

    /**
     * @param  array<string, ResourceDefinition>  $resources
     * @return array<string, ResourceDefinition>
     */
    private function addDeclaredResources(array $resources): array
    {
        $declared = (array) $this->config->get('admin.resources', []);

        foreach ($declared as $resource) {
            if ($resource instanceof AdminResource) {
                $definition = $resource->definition();
                $resources[$definition->name] = $definition;

                continue;
            }

            if ($resource instanceof ResourceDefinition) {
                $resources[$resource->name] = $resource;

                continue;
            }

            if (is_array($resource)) {
                $definition = ResourceDefinition::fromArray($resource);
                $resources[$definition->name] = $definition;
            }
        }

        return $resources;
    }

    /**
     * Resolve a manual override definition for a resource. Partial array
     * overrides are merged over the auto-detected definition so that a
     * developer may change only the bits they care about (e.g. filterable).
     */
    private function requestedOverrides(ResourceDefinition $definition): ?ResourceDefinition
    {
        $overrides = (array) $this->config->get('admin.resource_overrides', []);

        if (empty($overrides)) {
            return null;
        }

        $key = $definition->name;
        if (! isset($overrides[$key])) {
            $key = Str::plural($definition->name);
        }

        if (! isset($overrides[$key])) {
            return null;
        }

        $raw = $overrides[$key];

        if ($raw instanceof ResourceDefinition) {
            return $raw;
        }

        if (! is_array($raw)) {
            return null;
        }

        return ResourceDefinition::fromArray(array_merge($definition->toArray(), $raw));
    }
}
