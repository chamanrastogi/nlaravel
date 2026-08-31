<?php

declare(strict_types=1);

namespace App\Admin\DTOs;

use Illuminate\Contracts\Support\Arrayable;

/**
 * Immutable description of a single table column as discovered from the schema
 * or declared by the developer.
 */
final readonly class FieldDefinition implements Arrayable
{
    /**
     * @param  array<string, mixed>  $meta
     */
    public function __construct(
        public string $name,
        public string $type,
        public string $columnType,
        public bool $nullable,
        public bool $unique = false,
        public bool $primary = false,
        public mixed $default = null,
        public bool $hasDefault = false,
        public bool $fillable = true,
        public bool $hidden = false,
        public ?string $label = null,
        public ?string $validation = null,
        public array $options = [],
        public array $meta = [],
    ) {}

    /**
     * @param  array<string, mixed>  $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            name: $data['name'],
            type: $data['type'],
            columnType: $data['column_type'],
            nullable: $data['nullable'] ?? false,
            unique: $data['unique'] ?? false,
            primary: $data['primary'] ?? false,
            default: $data['default'] ?? null,
            hasDefault: $data['has_default'] ?? ($data['default'] !== null),
            fillable: $data['fillable'] ?? true,
            hidden: $data['hidden'] ?? false,
            label: $data['label'] ?? null,
            validation: $data['validation'] ?? null,
            options: $data['options'] ?? [],
            meta: $data['meta'] ?? [],
        );
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        return [
            'name' => $this->name,
            'type' => $this->type,
            'column_type' => $this->columnType,
            'nullable' => $this->nullable,
            'unique' => $this->unique,
            'primary' => $this->primary,
            'default' => $this->default,
            'has_default' => $this->hasDefault,
            'fillable' => $this->fillable,
            'hidden' => $this->hidden,
            'label' => $this->label,
            'validation' => $this->validation,
            'options' => $this->options,
            'meta' => $this->meta,
        ];
    }
}
