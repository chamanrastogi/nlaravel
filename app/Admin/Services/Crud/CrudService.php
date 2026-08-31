<?php

declare(strict_types=1);

namespace App\Admin\Services\Crud;

use App\Admin\DTOs\ResourceDefinition;
use App\Admin\Services\Query\QueryBuilderService;
use App\Admin\Services\Relationship\RelationshipService;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

final class CrudService
{
    public function __construct(
        private readonly ModelResolver $modelResolver,
        private readonly QueryBuilderService $queryBuilder,
        private readonly RelationshipService $relationships,
    ) {}

    public function index(Request $request, ResourceDefinition $resource): LengthAwarePaginator
    {
        $query = $this->queryBuilder->apply($request, $resource);

        $this->withEagerLoads($query, $resource, $request->query('include', null));

        return $this->queryBuilder->paginate($query, $request, $resource);
    }

    public function show(Request $request, ResourceDefinition $resource, int|string $id): Model
    {
        $model = $this->modelResolver->findOrFail($resource, $id);

        if (method_exists($model, 'load')) {
            $model->load($this->requestedRelationships($resource, $request->query('include', null)));
        }

        return $model;
    }

    public function store(Request $request, ResourceDefinition $resource): Model
    {
        $data = $this->validate($request, $resource, null);
        $model = $this->modelResolver->model($resource);

        $this->fill($model, $data['attributes'], $resource);
        $model->save();

        $this->relationships->sync($model, $data['relations'] ?? [], $resource);

        return $model;
    }

    public function update(Request $request, ResourceDefinition $resource, int|string $id): Model
    {
        $model = $this->modelResolver->findOrFail($resource, $id);
        $data = $this->validate($request, $resource, $id);

        $this->fill($model, $data['attributes'], $resource);
        $model->save();

        $this->relationships->sync($model, $data['relations'] ?? [], $resource);

        return $model;
    }

    public function delete(ResourceDefinition $resource, int|string $id): void
    {
        $model = $this->modelResolver->findOrFail($resource, $id);

        if ($resource->softDeletes) {
            $model->delete();

            return;
        }

        $model->forceDelete();
    }

    public function restore(ResourceDefinition $resource, int|string $id): void
    {
        $model = $this->modelResolver->findOrFail($resource, $id);

        if ($resource->softDeletes && in_array(SoftDeletes::class, class_uses_recursive($model), true)) {
            $model->restore();

            return;
        }

        throw new \RuntimeException("Resource [{$resource->name}] does not support restore.");
    }

    public function forceDelete(ResourceDefinition $resource, int|string $id): void
    {
        $model = $this->modelResolver->findOrFail($resource, $id);

        if ($this->supportsForceDelete($resource, $model)) {
            $model->forceDelete();

            return;
        }

        $model->delete();
    }

    public function bulkDelete(ResourceDefinition $resource, array $ids): int
    {
        $query = $this->modelResolver->query($resource)->whereKey($ids);

        return $resource->softDeletes
            ? $query->delete()
            : $query->forceDelete();
    }

    public function bulkRestore(ResourceDefinition $resource, array $ids): int
    {
        $query = $this->modelResolver->query($resource)->withTrashed()->whereKey($ids);

        return $query->restore();
    }

    public function bulkUpdate(ResourceDefinition $resource, array $ids, array $payload): int
    {
        $data = $this->validate(\Illuminate\Support\Facades\Request::create('/', 'POST', $payload), $resource, null);

        return $this->modelResolver->query($resource)
            ->whereKey($ids)
            ->update($data['attributes']);
    }

    private function withEagerLoads($query, ResourceDefinition $resource, ?string $include): void
    {
        $relations = $this->requestedRelationships($resource, $include);

        if ($relations !== []) {
            $query->with($relations);
        }
    }

    /**
     * Resolve which relationship names to eager-load. When an `include`
     * query param is supplied (comma-separated), only those declared
     * relationship names are loaded; otherwise all declared relationships
     * are loaded by default.
     *
     * @return array<int, string>
     */
    private function requestedRelationships(ResourceDefinition $resource, ?string $include): array
    {
        $available = array_map(
            static fn ($r) => $r->name,
            $resource->relationships,
        );

        if ($include === null || trim($include) === '') {
            return $available;
        }

        $requested = array_values(array_filter(array_map(
            'trim',
            explode(',', $include),
        )));

        return array_values(array_intersect($requested, $available));
    }

    /**
     * @return array<string, mixed>
     */
    private function validate(Request $request, ResourceDefinition $resource, int|string|null $id): array
    {
        [$rules, $relations] = $this->buildValidationRules($resource, $id);

        $validator = Validator::make($request->all(), $rules);

        if ($validator->fails()) {
            throw new ValidationException($validator);
        }

        return [
            'attributes' => $request->only(array_keys($rules)),
            'relations' => $request->input($relations, []),
        ];
    }

    /**
     * @return array{0: array<string, mixed>, 1: array<int, string>}
     */
    private function buildValidationRules(ResourceDefinition $resource, int|string|null $id): array
    {
        $rules = [];
        $relations = [];

        foreach ($resource->fields as $field) {
            if (! $field->fillable) {
                continue;
            }

            $fieldRules = $field->validation !== null
                ? explode('|', $field->validation)
                : [];

            if ($field->unique) {
                $fieldRules[] = Rule::unique($resource->table, $field->name)
                    ->ignore($id);
            }

            $rules[$field->name] = $fieldRules;
        }

        foreach ($resource->relationships as $relationship) {
            if ($relationship->fillable) {
                $relations[] = $relationship->name;
                $rules[$relationship->name] = ['nullable', 'array'];
            }
        }

        return [$rules, $relations];
    }

    /**
     * @param  array<string, mixed>  $data
     */
    private function fill(Model $model, array $data, ResourceDefinition $resource): void
    {
        $fillable = $resource->fillableFields();

        foreach ($data as $key => $value) {
            if (! in_array($key, $fillable, true)) {
                continue;
            }

            if (is_array($value)) {
                $value = json_encode($value);
            }

            $model->setAttribute($key, $this->castBoolean($value));
        }
    }

    private function castBoolean(mixed $value): mixed
    {
        if (is_bool($value)) {
            return $value;
        }

        if ($value === 'true' || $value === 'false') {
            return filter_var($value, FILTER_VALIDATE_BOOLEAN);
        }

        return $value;
    }

    private function supportsForceDelete(ResourceDefinition $resource, Model $model): bool
    {
        return in_array(SoftDeletes::class, class_uses_recursive($model), true);
    }
}
