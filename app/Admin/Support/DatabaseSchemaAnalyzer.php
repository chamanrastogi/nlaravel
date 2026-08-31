<?php

declare(strict_types=1);

namespace App\Admin\Support;

use App\Admin\Contracts\SchemaAnalyzer;
use Illuminate\Database\Schema\Builder;
use Illuminate\Support\Facades\Schema;
use Throwable;

/**
 * Introspects the live database using Laravel's schema builder.
 * This is the reliable, runtime-safe source of table/column metadata.
 */
final class DatabaseSchemaAnalyzer implements SchemaAnalyzer
{
    private ?array $cache = null;

    public function __construct(
        private readonly FieldTypeMapper $mapper,
    ) {}

    public function tables(): array
    {
        if ($this->cache !== null) {
            return $this->cache;
        }

        $schema = $this->defaultSchema();
        $database = $schema->getConnection()->getDatabaseName();
        $tables = [];

        foreach ($this->listTableNames($schema, $database) as $table) {
            $description = $this->describe($table);

            if ($description !== []) {
                $tables[] = $description;
            }
        }

        return $this->cache = $tables;
    }

    /**
     * @return array<int, string>
     */
    public function tableNames(): array
    {
        return array_map(fn (array $t) => $t['name'], $this->tables());
    }

    public function describe(string $table): array
    {
        $schema = $this->defaultSchema();
        $database = $schema->getConnection()->getDatabaseName();

        if (! $this->tableExists($schema, $database, $table)) {
            return [];
        }

        $columns = $this->columns($schema, $table);
        $indexes = $this->indexes($schema, $table);
        $foreignKeys = $this->foreignKeys($schema, $table);

        $columns = $this->enhanceColumns($columns, $indexes, $foreignKeys);

        return [
            'connection' => config('database.default'),
            'name' => $table,
            'columns' => $columns,
            'indexes' => $indexes,
            'foreign_keys' => $foreignKeys,
        ];
    }

    /**
     * @return array<int, string>
     */
    private function listTableNames(Builder $schema, string $database): array
    {
        // Prefer scoped listing (correct on multi-schema MySQL servers).
        try {
            $scoped = $schema->getTables($database);
            if ($scoped !== []) {
                return array_map(static fn (array $t) => $t['name'], $scoped);
            }
        } catch (Throwable) {
            // Fall through to unscoped listing.
        }

        try {
            return array_map(static fn (array $t) => $t['name'], $schema->getTables());
        } catch (Throwable) {
            $prefix = $schema->getConnection()->getTablePrefix();

            return array_map(
                static fn (string $t) => preg_replace("/^{$prefix}/", '', $t) ?? $t,
                (array) $schema->getConnection()->select('SHOW TABLES'),
            );
        }
    }

    private function tableExists(Builder $schema, string $database, string $table): bool
    {
        return in_array($table, $this->listTableNames($schema, $database), true);
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    private function columns(Builder $schema, string $table): array
    {
        try {
            return $schema->getColumns($table);
        } catch (Throwable) {
            return [];
        }
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    private function indexes(Builder $schema, string $table): array
    {
        try {
            return $schema->getIndexes($table);
        } catch (Throwable) {
            return [];
        }
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    private function foreignKeys(Builder $schema, string $table): array
    {
        try {
            return $schema->getForeignKeys($table);
        } catch (Throwable) {
            return [];
        }
    }

    /**
     * Augment raw columns with unique/primary/nullable/default metadata.
     *
     * @param  array<int, array<string, mixed>>  $columns
     * @param  array<int, array<string, mixed>>  $indexes
     * @return array<int, array<string, mixed>>
     */
    private function enhanceColumns(array $columns, array $indexes, array $foreignKeys): array
    {
        $foreignColumns = array_map(
            static fn (array $fk) => $fk['columns'][0] ?? null,
            $foreignKeys,
        );

        foreach ($columns as &$column) {
            $name = $column['name'];
            $column['primary'] = false;
            $column['unique'] = false;
            $column['foreign'] = in_array($name, $foreignColumns, true);

            // Normalize nullable to boolean.
            $column['nullable'] = (bool) ($column['nullable'] ?? false);

            // Strip quotes from defaults like 'NULL' / '0'.
            $column['default'] = $this->normalizeDefault($column['default'] ?? null);
            $column['has_default'] = $column['default'] !== null || in_array($column['type_name'] ?? '', ['timestamp', 'datetime'], true);

            // Strip unsigned suffix / length from type.
            $column['type'] = $column['type_name'] ?? $column['type'] ?? 'string';

            if ($column['auto_increment'] ?? false) {
                $column['primary'] = true;
            }
        }

        foreach ($columns as &$column) {
            foreach ($indexes as $index) {
                $inIndex = in_array($column['name'], $index['columns'] ?? [], true);

                if (($index['primary'] ?? false) && $inIndex) {
                    $column['primary'] = true;
                }
                if (($index['unique'] ?? false) && $inIndex) {
                    $column['unique'] = true;
                }
            }
        }

        return $columns;
    }

    private function normalizeDefault(mixed $default): mixed
    {
        if ($default === null) {
            return null;
        }

        $value = trim((string) $default);

        if ($value === '' || strtoupper($value) === 'NULL') {
            return null;
        }

        if (is_numeric($value)) {
            return str_contains($value, '.') ? (float) $value : (int) $value;
        }

        return trim($value, "'\"");
    }

    private function defaultSchema(): Builder
    {
        return Schema::connection(config('database.default'));
    }
}
