<?php

declare(strict_types=1);

namespace App\Admin\Support;

use Illuminate\Contracts\Config\Repository;

/**
 * Maps a database column type to a logical admin field type.
 */
final class FieldTypeMapper
{
    public function __construct(
        private readonly Repository $config,
    ) {}

    /**
     * @param  array<string, mixed>  $column
     */
    public function map(array $column): string
    {
        $type = strtolower($this->normalizeType($column['type'] ?? $column['type_name'] ?? 'string'));

        if ($this->isForeignKey($column)) {
            return 'relation';
        }

        $map = array_merge(
            $this->databaseTypeMap(),
            (array) $this->config->get('admin.field_types', []),
        );

        return $map[$type] ?? 'text';
    }

    /**
     * @return array<string, string>
     */
    private function databaseTypeMap(): array
    {
        return [
            'varchar' => 'text',
            'char' => 'text',
            'text' => 'textarea',
            'mediumtext' => 'textarea',
            'longtext' => 'textarea',
            'int' => 'number',
            'integer' => 'number',
            'tinyint' => 'boolean',
            'smallint' => 'number',
            'mediumint' => 'number',
            'bigint' => 'number',
            'decimal' => 'decimal',
            'double' => 'decimal',
            'float' => 'decimal',
            'date' => 'date',
            'datetime' => 'datetime',
            'timestamp' => 'datetime',
            'time' => 'time',
            'year' => 'number',
            'json' => 'json',
            'jsonb' => 'json',
            'enum' => 'select',
            'set' => 'select',
        ];
    }

    /**
     * @param  array<string, mixed>  $column
     */
    public function isForeignKey(array $column): bool
    {
        return str_ends_with((string) ($column['name'] ?? ''), '_id');
    }

    /**
     * Strips common database suffixes (unsigned, nullable, precision) from a raw type.
     */
    private function normalizeType(string $type): string
    {
        $type = preg_replace('/\s+unsigned/i', '', $type) ?? $type;
        $type = preg_replace('/\s+nullable/i', '', $type) ?? $type;
        $type = preg_replace('/\(.*?\)/', '', $type);

        return trim($type);
    }
}
