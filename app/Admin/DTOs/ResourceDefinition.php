<?php

declare(strict_types=1);

namespace App\Admin\DTOs;

use Illuminate\Contracts\Support\Arrayable;

/**
 * A fully resolved admin resource that the CRUD engine + metadata API operate on.
 */
final readonly class ResourceDefinition implements Arrayable
{
    /**
     * @param  array<int, FieldDefinition>  $fields
     * @param  array<int, RelationshipDefinition>  $relationships
     * @param  array<int, string>  $searchable
     * @param  array<int, string>  $sortable
     * @param  array<int, string>  $filterable
     */
    public function __construct(
        public string $name,
        public string $label,
        public string $table,
        public string $model,
        public string $primaryKey = 'id',
        public array $fields = [],
        public array $relationships = [],
        public array $searchable = [],
        public array $sortable = [],
        public array $filterable = [],
        public int $perPage = 20,
        public bool $softDeletes = false,
        public bool $timestamps = false,
        public bool $detected = true,
        public ?string $singular = null,
        public bool $hidden = false,
    ) {}

    /**
     * @param  array<string, mixed>  $data
     */
    public static function fromArray(array $data): self
    {
        $fields = array_map(
            fn (array $f) => $f instanceof FieldDefinition ? $f : FieldDefinition::fromArray($f),
            $data['fields'] ?? [],
        );

        $relationships = array_map(
            fn (array $r) => $r instanceof RelationshipDefinition ? $r : RelationshipDefinition::fromArray($r),
            $data['relationships'] ?? [],
        );

        return new self(
            name: $data['name'],
            label: $data['label'],
            table: $data['table'],
            model: $data['model'],
            primaryKey: $data['primary_key'] ?? 'id',
            fields: $fields,
            relationships: $relationships,
            searchable: $data['searchable'] ?? [],
            sortable: $data['sortable'] ?? [],
            filterable: $data['filterable'] ?? [],
            perPage: $data['per_page'] ?? 20,
            softDeletes: $data['soft_deletes'] ?? false,
            timestamps: $data['timestamps'] ?? false,
            detected: $data['detected'] ?? true,
            singular: $data['singular'] ?? null,
            hidden: $data['hidden'] ?? false,
        );
    }

    /**
     * Merge a manually declared definition over a detected one.
     */
    public function merge(ResourceDefinition $override): self
    {
        $fields = $this->fields;
        foreach ($override->fields as $field) {
            $fields = array_filter($fields, fn (FieldDefinition $f) => $f->name !== $field->name);
            $fields[] = $field;
        }

        $relationships = $this->relationships;
        foreach ($override->relationships as $relationship) {
            $relationships = array_filter($relationships, fn (RelationshipDefinition $r) => $r->name !== $relationship->name);
            $relationships[] = $relationship;
        }

        return new self(
            name: $override->name ?? $this->name,
            label: $override->label ?? $this->label,
            table: $override->table ?? $this->table,
            model: $override->model ?? $this->model,
            primaryKey: $override->primaryKey ?? $this->primaryKey,
            fields: array_values($fields),
            relationships: array_values($relationships),
            searchable: $override->searchable !== [] ? $override->searchable : $this->searchable,
            sortable: $override->sortable !== [] ? $override->sortable : $this->sortable,
            filterable: $override->filterable !== [] ? $override->filterable : $this->filterable,
            perPage: $override->perPage ?? $this->perPage,
            softDeletes: $override->softDeletes || $this->softDeletes,
            timestamps: $override->timestamps || $this->timestamps,
            detected: false,
            singular: $override->singular ?? $this->singular,
            hidden: $override->hidden || $this->hidden,
        );
    }

    /**
     * @return array<int, string> the field names usable for mass assignment
     */
    public function fillableFields(): array
    {
        return array_map(
            fn (FieldDefinition $f) => $f->name,
            array_filter($this->fields, fn (FieldDefinition $f) => $f->fillable),
        );
    }

    /**
     * @return array<int, string>
     */
    public function hiddenFields(): array
    {
        return array_map(
            fn (FieldDefinition $f) => $f->name,
            array_filter($this->fields, fn (FieldDefinition $f) => $f->hidden),
        );
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        return [
            'name' => $this->name,
            'label' => $this->label,
            'singular' => $this->singular ?? str($this->label)->singular()->toString(),
            'table' => $this->table,
            'model' => $this->model,
            'primary_key' => $this->primaryKey,
            'fields' => array_map(fn (FieldDefinition $f) => $f->toArray(), $this->fields),
            'relationships' => array_map(fn (RelationshipDefinition $r) => $r->toArray(), $this->relationships),
            'searchable' => $this->searchable,
            'sortable' => $this->sortable,
            'filterable' => $this->filterable,
            'per_page' => $this->perPage,
            'soft_deletes' => $this->softDeletes,
            'timestamps' => $this->timestamps,
            'detected' => $this->detected,
            'hidden' => $this->hidden,
        ];
    }
}
