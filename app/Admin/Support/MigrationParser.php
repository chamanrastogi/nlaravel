<?php

declare(strict_types=1);

namespace App\Admin\Support;

use Illuminate\Support\Str;
use Illuminate\Support\Traits\Macroable;

/**
 * Reads Laravel migration files and derives a lightweight schema description.
 * It does NOT require a database connection, so it can analyse a project that
 * has not yet been migrated. The live DatabaseSchemaAnalyzer is preferred at
 * runtime; this parser is used by admin:analyze / admin:sync and as a fallback.
 */
final class MigrationParser
{
    use Macroable;

    public const DEFAULT_MIGRATIONS_PATH = '/database/migrations';

    public function __construct(
        private readonly ?string $path = null,
    ) {}

    /**
     * Parse every migration file and return table descriptions keyed by table name.
     *
     * @return array<string, array<string, mixed>>
     */
    public function parse(): array
    {
        $tables = [];

        foreach ($this->migrationFiles() as $file) {
            $source = file_get_contents($file);
            if ($source === false) {
                continue;
            }

            $this->parseFile($source, $tables);
        }

        return $tables;
    }

    /**
     * @return array<int, string>
     */
    public function migrationFiles(): array
    {
        $dir = $this->resolvePath();

        if (! is_dir($dir)) {
            return [];
        }

        $files = glob($dir.'/*.php') ?: [];

        sort($files);

        return $files;
    }

    /**
     * @param  array<string, array<string, mixed>>  $tables
     */
    private function parseFile(string $source, array &$tables): void
    {
        // Detect Schema::create('table', ...) and Schema::table('table', ...)
        preg_match_all(
            '/Schema::(create|table)\s*\(\s*[\'"](?<table>[\w.]+)[\'"]\s*,\s*(?:function|static function)\s*\(?\s*\$table\s*\)?\s*\{/',
            $source,
            $creates,
            PREG_OFFSET_CAPTURE | PREG_SET_ORDER,
        );

        if (empty($creates)) {
            return;
        }

        foreach ($creates as $create) {
            $table = $create['table'][0];
            $tables[$table] ??= [
                'name' => $table,
                'create' => $create[1][0] === 'create',
                'columns' => [],
                'indexes' => [],
                'foreign_keys' => [],
            ];

            $this->extractColumns($source, $create[0][1], $tables[$table]);
        }
    }

    /**
     * @param  array<string, mixed>  $table
     */
    private function extractColumns(string $source, int $offset, array &$table): void
    {
        $segment = substr($source, $offset, $this->closureLength($source, $offset));

        // $table->type('name', ...)
        preg_match_all(
            '/\$table->(?<method>[\w]+)\s*\(\s*[\'"](?<name>[\w.]+)[\'"]\s*(?:,\s*(?<params>.*?))?\)\s*;/',
            $segment,
            $matches,
            PREG_SET_ORDER,
        );

        foreach ($matches as $m) {
            $method = $m['method'];
            $name = $m['name'];

            if (in_array($method, [
                'index', 'unique', 'primary', 'foreign', 'foreignId',
                'foreignUuid', 'foreignUlid', 'foreign', 'softDeletes',
                'timestamps', 'rememberToken', 'constrained',
            ], true)) {
                if (in_array($method, ['softDeletes'], true)) {
                    $table['columns']['deleted_at'] = [
                        'name' => 'deleted_at',
                        'type' => 'timestamp',
                        'nullable' => true,
                        'soft_deletes' => true,
                    ];
                }

                continue;
            }

            $nullable = str_contains($segment, $this->nullableHint($name));
            $params = $m['params'] ?? '';
            $length = null;

            if (preg_match('/\b(\d+)\b/', $params, $pm)) {
                $length = (int) $pm[1];
            }

            $default = $this->defaultValue($segment, $name);

            $table['columns'][$name] = [
                'name' => $name,
                'type' => $method,
                'nullable' => $nullable || str_contains($segment, "\$table->{$method}('{$name}')"),
                'default' => $default,
                'has_default' => $default !== null,
                'length' => $length,
            ];
        }

        // foreignId()->constrained()
        $this->extractConstrained($segment, $table);
    }

    /**
     * @param  array<string, mixed>  $table
     */
    private function extractConstrained(string $segment, array &$table): void
    {
        preg_match_all(
            '/\$table->foreignId\s*\(\s*[\'"](?<name>[\w]+)[\'"]\s*\)\s*->\s*constrained\s*\(\s*[\'"]?(?<ref>[\w]+)?[\'"]?\s*\)/',
            $segment,
            $matches,
            PREG_SET_ORDER,
        );

        foreach ($matches as $m) {
            $name = $m['name'];
            $table['foreign_keys'][] = [
                'column' => $name,
                'references' => 'id',
                'on' => $m['ref'] !== '' ? $m['ref'] : Str::plural(Str::beforeLast($name, '_id')),
            ];
        }
    }

    private function closureLength(string $source, int $offset): int
    {
        $length = strlen($source) - $offset;
        $end = strpos($source, '});', $offset);

        return $end !== false ? ($end - $offset) : $length;
    }

    private function nullableHint(string $column): string
    {
        return $column;
    }

    private function defaultValue(string $segment, string $column): mixed
    {
        if (preg_match("/->default\s*\(([^)]*)\)/", $segment, $m)) {
            $value = trim($m[1]);

            return match (true) {
                $value === 'true' => true,
                $value === 'false' => false,
                $value === 'null' => null,
                is_numeric($value) => (int) $value,
                default => trim($value, '"\''),
            };
        }

        return null;
    }

    private function resolvePath(): string
    {
        if ($this->path !== null) {
            return $this->path;
        }

        return base_path(self::DEFAULT_MIGRATIONS_PATH);
    }
}
