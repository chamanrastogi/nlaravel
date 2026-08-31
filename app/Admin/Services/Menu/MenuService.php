<?php

declare(strict_types=1);

namespace App\Admin\Services\Menu;

use App\Admin\Models\AdminMenuItem;
use App\Admin\Models\AdminModule;
use App\Admin\Support\ResourceRegistry;
use Illuminate\Support\Collection;

final class MenuService
{
    public function __construct(
        private readonly ResourceRegistry $registry,
    ) {}

    /**
     * @return Collection<int, array<string, mixed>>
     */
    public function menu(): Collection
    {
        $items = AdminMenuItem::query()
            ->where('is_active', true)
            ->whereNull('parent_id')
            ->orderBy('sort_order')
            ->get();

        return $items->map(fn (AdminMenuItem $item) => $this->present($item));
    }

    /**
     * Build menu items from detected resources if no persisted menu exists.
     *
     * @return Collection<int, array<string, mixed>>
     */
    public function generatedMenu(): Collection
    {
        return collect($this->registry->all())
            ->filter(fn ($resource) => ! $resource->hidden)
            ->map(function ($resource, $key) {
                return [
                    'label' => $resource->label,
                    'route' => "admin.{$resource->name}.index",
                    'resource' => $resource->name,
                    'icon' => null,
                    'permission' => "{$resource->name}.view",
                    'sort_order' => 0,
                    'children' => [],
                ];
            })
            ->values();
    }

    /**
     * Sync persisted menu items with detected resources.
     */
    public function syncFromResources(): void
    {
        foreach ($this->registry->all() as $resource) {
            $existing = AdminMenuItem::query()->where('resource', $resource->name)->first();

            if ($existing === null) {
                AdminMenuItem::query()->create([
                    'module_id' => $this->moduleId($resource->name),
                    'label' => $resource->label,
                    'resource' => $resource->name,
                    'route' => "admin.{$resource->name}.index",
                    'permission' => "{$resource->name}.view",
                    'sort_order' => 0,
                    'is_active' => true,
                ]);
            }
        }
    }

    /**
     * @return array<string, mixed>
     */
    private function present(AdminMenuItem $item): array
    {
        return [
            'id' => $item->id,
            'label' => $item->label,
            'route' => $item->route,
            'resource' => $item->resource,
            'icon' => $item->icon,
            'permission' => $item->permission,
            'sort_order' => $item->sort_order,
            'children' => $item->children->map(fn (AdminMenuItem $child) => $this->present($child))->values(),
        ];
    }

    private function moduleId(string $resource): ?int
    {
        return AdminModule::query()->where('name', $resource)->value('id');
    }
}
