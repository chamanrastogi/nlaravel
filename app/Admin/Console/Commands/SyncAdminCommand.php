<?php

declare(strict_types=1);

namespace App\Admin\Console\Commands;

use App\Admin\Models\AdminModule;
use App\Admin\Services\Permission\PermissionService;
use App\Admin\Support\ResourceRegistry;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Schema;

final class SyncAdminCommand extends Command
{
    protected $signature = 'admin:sync';

    protected $description = 'Re-analyze the database, update admin metadata and generate missing permissions';

    public function handle(ResourceRegistry $registry, PermissionService $permissions): int
    {
        $this->info('Synchronising admin resources...');

        $registry->clear();
        $resources = $registry->all();

        if ($resources === []) {
            $this->warn('No resources detected. Ensure the database is migrated.');

            return self::FAILURE;
        }

        $created = 0;
        $changed = 0;
        $unchanged = 0;

        foreach ($resources as $resource) {
            if (! Schema::hasTable('admin_modules')) {
                break;
            }

            $existing = AdminModule::query()->where('name', $resource->name)->first();

            $attributes = [
                'label' => $resource->label,
                'table' => $resource->table,
                'model' => $resource->model,
                'primary_key' => $resource->primaryKey,
                'fields' => $resource->fields ? array_map(fn ($f) => $f->toArray(), $resource->fields) : null,
                'relationships' => $resource->relationships ? array_map(fn ($r) => $r->toArray(), $resource->relationships) : null,
                'searchable' => $resource->searchable,
                'sortable' => $resource->sortable,
                'filterable' => $resource->filterable,
                'per_page' => $resource->perPage,
                'soft_deletes' => $resource->softDeletes,
                'timestamps_table' => $resource->timestamps,
                'is_detected' => $resource->detected,
            ];

            if ($existing === null) {
                $existing = AdminModule::query()->create(array_merge($attributes, ['name' => $resource->name]));
                $created++;
                $this->info("  + {$resource->name} (created)");

                continue;
            }

            if (! $this->isDirty($existing, $attributes)) {
                $unchanged++;
                $this->line("  = {$resource->name} (unchanged)");

                continue;
            }

            $existing->update($attributes);
            $changed++;
            $this->info("  ~ {$resource->name} (updated)");
        }

        $this->newLine();

        if (config('admin.permissions.auto_generate', true)) {
            $names = [];
            foreach ($resources as $resource) {
                $names = array_merge($names, $permissions->generateForResource($resource->name));
            }

            $generated = $permissions->ensurePermissions(array_values(array_unique($names)));

            $this->info('Missing permissions generated. '.count($generated).' created.');
        }

        $this->info("Summary: {$created} created, {$changed} updated, {$unchanged} unchanged. Manual overrides preserved.");

        return self::SUCCESS;
    }

    /**
     * Compare the in-memory (detected) attributes against an existing module
     * to decide whether re-saving is required.
     *
     * @param  array<string, mixed>  $attributes
     */
    private function isDirty(AdminModule $existing, array $attributes): bool
    {
        foreach ($attributes as $column => $value) {
            if ($column === 'is_detected') {
                continue;
            }

            $current = $existing->getAttribute($column);

            if ($this->normalize($current) !== $this->normalize($value)) {
                return true;
            }
        }

        return false;
    }

    private function normalize(mixed $value): mixed
    {
        if (is_bool($value)) {
            return $value ? '1' : '0';
        }

        if (is_array($value)) {
            ksort($value);

            return json_encode($value);
        }

        return (string) ($value ?? '');
    }
}
