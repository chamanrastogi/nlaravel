<?php

declare(strict_types=1);

namespace App\Admin\Support;

use App\Admin\DTOs\FieldDefinition;
use App\Admin\DTOs\RelationshipDefinition;
use App\Admin\DTOs\ResourceDefinition;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

/**
 * Builds ResourceDefinitions from raw schema descriptions and enriches them
 * with metadata gleaned from existing Eloquent models where available.
 */
final class ResourceDefinitionBuilder
{
    public function __construct(
        private readonly FieldTypeMapper $mapper,
        private readonly ModelMetadataResolver $modelResolver,
    ) {}

    /**
     * @param  array<string, mixed>  $table
     */
    public function build(array $table, array $excludedTables = []): ?ResourceDefinition
    {
        $name = $table['name'];

        if (in_array($name, $excludedTables, true)) {
            return null;
        }

        $columns = $table['columns'] ?? [];
        if (empty($columns)) {
            return null;
        }

        $model = $this->modelResolver->resolve($name);
        $softDeletes = $this->hasSoftDeletes($columns, $model);
        $timestamps = $this->hasTimestamps($columns, $model);

        $fields = $this->buildFields($columns, $name, $model);
        $relationships = $this->buildRelationships($table, $fields, $name, $model);

        $searchable = $this->defaultSearchable($fields);
        $sortable = $this->defaultSortable($fields);
        $filterable = $this->defaultFilterable($fields);

        return new ResourceDefinition(
            name: Str::snake(Str::pluralStudly($name)),
            label: Str::title(str_replace('_', ' ', $name)),
            table: $name,
            model: $model,
            primaryKey: $this->primaryKey($columns),
            fields: $fields,
            relationships: $relationships,
            searchable: $searchable,
            sortable: $sortable,
            filterable: $filterable,
            perPage: 20,
            softDeletes: $softDeletes,
            timestamps: $timestamps,
            detected: true,
        );
    }

    /**
     * @param  array<string, mixed>  $table
     * @return array<int, FieldDefinition>
     */
    private function buildFields(array $columns, string $table, ?string $model): array
    {
        $fillable = $this->fillable($model);
        $hidden = $this->hidden($model);

        $fields = [];

        foreach ($columns as $column) {
            $name = $column['name'];
            $isPrimary = (bool) ($column['primary'] ?? false);

            $fields[] = new FieldDefinition(
                name: $name,
                type: $this->mapper->map($column),
                columnType: $this->normalizeColumnType($column['type'] ?? 'string'),
                nullable: (bool) ($column['nullable'] ?? false),
                unique: (bool) ($column['unique'] ?? false),
                primary: $isPrimary,
                default: $column['default'] ?? null,
                hasDefault: (bool) ($column['has_default'] ?? ($column['default'] !== null)),
                fillable: $this->isFillable($fillable, $name, $isPrimary),
                hidden: in_array($name, $hidden, true),
                label: Str::title(str_replace('_', ' ', $name)),
                validation: $this->validationFor($column, $name),
            );
        }

        return $fields;
    }

    /**
     * @param  array<string, mixed>  $table
     * @param  array<int, FieldDefinition>  $fields
     * @return array<int, RelationshipDefinition>
     */
    private function buildRelationships(array $table, array $fields, string $tableName, ?string $model): array
    {
        $relationships = [];

        foreach ($table['foreign_keys'] ?? [] as $fk) {
            $column = $fk['column'] ?? null;
            if ($column === null) {
                continue;
            }

            $relName = Str::camel(Str::beforeLast($column, '_id'));
            $relatedModel = $this->modelResolver->resolve($fk['on'] ?? Str::plural($relName));

            $relationships[] = new RelationshipDefinition(
                name: $relName,
                type: 'belongsTo',
                relatedModel: $relatedModel,
                foreignKey: $column,
                localKey: 'id',
                fillable: true,
            );
        }

        return $relationships;
    }

    /**
     * @param  array<int, FieldDefinition>  $fields
     * @return array<int, string>
     */
    private function defaultSearchable(array $fields): array
    {
        return $this->fieldNames($fields, ['string', 'text']);
    }

    /**
     * @param  array<int, FieldDefinition>  $fields
     * @return array<int, string>
     */
    private function defaultSortable(array $fields): array
    {
        return $this->fieldNames($fields, ['text', 'number', 'decimal', 'date', 'datetime', 'boolean']);
    }

    /**
     * @param  array<int, FieldDefinition>  $fields
     * @return array<int, string>
     */
    private function defaultFilterable(array $fields): array
    {
        return $this->fieldNames($fields, ['boolean', 'date', 'datetime', 'relation']);
    }

    /**
     * @param  array<int, FieldDefinition>  $fields
     * @param  array<int, string>  $types
     * @return array<int, string>
     */
    private function fieldNames(array $fields, array $types): array
    {
        return array_map(
            static fn (FieldDefinition $f) => $f->name,
            array_filter($fields, static fn (FieldDefinition $f) => in_array($f->type, $types, true)),
        );
    }

    /**
     * @return array<int, string>
     */
    private function fillable(?string $model): array
    {
        if ($model === null || ! class_exists($model)) {
            return [];
        }

        return (array) (new $model)->getFillable();
    }

    /**
     * @return array<int, string>
     */
    private function hidden(?string $model): array
    {
        if ($model === null || ! class_exists($model)) {
            return [];
        }

        return (array) (new $model)->getHidden();
    }

    /**
     * @param  array<int, string>  $fillable
     */
    private function isFillable(array $fillable, string $column, bool $primary): bool
    {
        if ($primary) {
            return false;
        }

        if (in_array($column, [
            'created_at', 'updated_at', 'email_verified_at', 'remember_token',
            'deleted_at', 'password',
        ], true)) {
            return false;
        }

        // Empty fillable on the model (e.g. $guarded = []) means all columns are
        // mass-assignable; a non-empty list restricts it.
        if ($fillable === []) {
            return true;
        }

        return in_array($column, $fillable, true);
    }

    private function primaryKey(array $columns): string
    {
        foreach ($columns as $column) {
            if ($column['primary'] ?? false) {
                return $column['name'];
            }
        }

        return 'id';
    }

    private function hasSoftDeletes(array $columns, ?string $model): bool
    {
        foreach ($columns as $column) {
            if (($column['name'] ?? null) === 'deleted_at') {
                return true;
            }
        }

        if ($model !== null && class_exists($model)) {
            return in_array(SoftDeletes::class, class_uses_recursive($model), true);
        }

        return false;
    }

    private function hasTimestamps(array $columns, ?string $model): bool
    {
        $names = array_column($columns, 'name');

        if (in_array('created_at', $names, true) && in_array('updated_at', $names, true)) {
            return true;
        }

        if ($model !== null && class_exists($model)) {
            return (new $model)->usesTimestamps();
        }

        return false;
    }

    /**
     * @param  array<string, mixed>  $column
     */
    private function validationFor(array $column, string $name): ?string
    {
        $rules = [];

        if (! ($column['nullable'] ?? false)) {
            $rules[] = 'required';
        } else {
            $rules[] = 'nullable';
        }

        $rules[] = match ($this->mapper->map($column)) {
            'number' => 'integer',
            'decimal' => 'numeric',
            'date' => 'date',
            'datetime' => 'date',
            'boolean' => 'boolean',
            default => 'string',
        };

        if ($column['unique'] ?? false) {
            $rules[] = 'unique';
        }

        return implode('|', $rules);
    }

    private function normalizeColumnType(string $type): string
    {
        $type = preg_replace('/\s+unsigned/i', '', $type) ?? $type;
        $type = preg_replace('/\s+nullable/i', '', $type) ?? $type;
        $type = preg_replace('/\(.*?\)/', '', $type);

        return trim($type);
    }
}
