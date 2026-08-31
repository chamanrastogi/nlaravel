<?php

declare(strict_types=1);

namespace App\Admin\Http\Resources;

use App\Admin\DTOs\FieldDefinition;
use App\Admin\DTOs\ResourceDefinition;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

final class ResourceRecordResource extends JsonResource
{
    protected ResourceDefinition $definition;

    public function __construct(Model $model, ?ResourceDefinition $definition = null)
    {
        parent::__construct($model);

        $this->definition = $definition;
    }

    public function toArray(Request $request): array
    {
        $model = $this->resource;
        $visible = $this->visibleFields();
        $data = [];

        foreach ($visible as $field) {
            $data[$field->name] = $this->value($model, $field);
        }

        foreach ($this->definition?->relationships ?? [] as $relationship) {
            if ($model->relationLoaded($relationship->name)) {
                $data[$relationship->name] = $model->getRelation($relationship->name);
            }
        }

        return $data;
    }

    private function visibleFields(): array
    {
        if ($this->definition === null) {
            return (array) $this->resource->getAttributes();
        }

        $hidden = $this->definition->hiddenFields();

        return array_values(array_filter(
            $this->definition->fields,
            fn ($field) => ! in_array($field->name, $hidden, true),
        ));
    }

    private function value(Model $model, FieldDefinition $field): mixed
    {
        $raw = $model->getAttribute($field->name);

        if (is_object($raw) && method_exists($raw, 'toArray')) {
            return $raw->toArray();
        }

        return $raw;
    }
}
