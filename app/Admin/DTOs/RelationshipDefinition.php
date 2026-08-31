<?php

declare(strict_types=1);

namespace App\Admin\DTOs;

use Illuminate\Contracts\Support\Arrayable;

final readonly class RelationshipDefinition implements Arrayable
{
    /**
     * @param  array<string, mixed>  $meta
     */
    public function __construct(
        public string $name,
        public string $type,
        public string $relatedModel,
        public string $foreignKey,
        public string $localKey,
        public ?string $pivotTable = null,
        public bool $nullable = false,
        public bool $fillable = false,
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
            relatedModel: $data['related_model'],
            foreignKey: $data['foreign_key'],
            localKey: $data['local_key'],
            pivotTable: $data['pivot_table'] ?? null,
            nullable: $data['nullable'] ?? false,
            fillable: $data['fillable'] ?? false,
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
            'related_model' => $this->relatedModel,
            'foreign_key' => $this->foreignKey,
            'local_key' => $this->localKey,
            'pivot_table' => $this->pivotTable,
            'nullable' => $this->nullable,
            'fillable' => $this->fillable,
            'meta' => $this->meta,
        ];
    }
}
