<?php

declare(strict_types=1);

namespace App\Admin\Services\Relationship;

use App\Admin\DTOs\ResourceDefinition;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

/**
 * Handles syncing of relation payloads onto a model after persistence.
 */
final class RelationshipService
{
    /**
     * @param  array<string, mixed>  $relations
     */
    public function sync(Model $model, array $relations, ResourceDefinition $resource): void
    {
        foreach ($resource->relationships as $definition) {
            $relatedModel = $definition->relatedModel;

            if (! array_key_exists($definition->name, $relations)) {
                continue;
            }

            $value = $relations[$definition->name];

            if ($definition->type === 'belongsToMany' && $definition->pivotTable) {
                $this->syncManyToMany($model, $definition->name, $value);

                continue;
            }

            if ($definition->type === 'belongsTo') {
                $model->{$definition->foreignKey} = $value !== null && $value !== [] ? (is_array($value) ? ($value['id'] ?? $value[0] ?? null) : $value) : null;
                $model->save();

                continue;
            }
        }
    }

    private function syncManyToMany(Model $model, string $relation, mixed $value): void
    {
        $related = $model->{$relation}();

        if ($related instanceof BelongsToMany) {
            $related->sync(is_array($value) ? $value : [$value]);
        }
    }
}
