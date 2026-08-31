<?php

declare(strict_types=1);

namespace App\Admin\Services\Query;

use App\Admin\DTOs\ResourceDefinition;
use App\Admin\Services\Crud\ModelResolver;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;

/**
 * Builds safe Eloquent queries from validated request input. Only the fields
 * declared on the resource definition (searchable/sortable/filterable) are ever
 * trusted — raw user column names are never passed to the query builder.
 */
final class QueryBuilderService
{
    public function __construct(
        private readonly ModelResolver $modelResolver,
    ) {}

    public function apply(Request $request, ResourceDefinition $resource): Builder
    {
        $query = $this->modelResolver->query($resource);

        $this->applySearch($request, $query, $resource);
        $this->applyFilters($request, $query, $resource);
        $this->applySort($request, $query, $resource);

        if ($resource->softDeletes) {
            $this->applyTrashed($request, $query);
        }

        return $query;
    }

    public function paginate(Builder $query, Request $request, ResourceDefinition $resource): LengthAwarePaginator
    {
        $perPage = $request->integer('per_page');
        $max = (int) config('admin.pagination.max', 100);
        $default = $resource->perPage ?: (int) config('admin.pagination.default', 20);

        if ($perPage <= 0) {
            $perPage = $default;
        }

        if ($perPage > $max) {
            $perPage = $max;
        }

        return $query->paginate($perPage);
    }

    private function applySearch(Request $request, Builder $query, ResourceDefinition $resource): void
    {
        $term = trim((string) $request->query('search', ''));
        if ($term === '') {
            return;
        }

        $searchable = array_values(array_filter(
            $resource->searchable,
            fn (string $field) => $this->ownColumnExists($resource, $field),
        ));

        if ($searchable !== []) {
            $query->where(function (Builder $q) use ($searchable, $term) {
                foreach ($searchable as $field) {
                    $q->orWhere($field, 'like', '%'.$term.'%');
                }
            });
        }
    }

    private function applyFilters(Request $request, Builder $query, ResourceDefinition $resource): void
    {
        $raw = $request->query('filter');

        if (! is_array($raw)) {
            return;
        }

        foreach ($raw as $field => $value) {
            $field = (string) $field;

            if (! in_array($field, $resource->filterable, true)) {
                continue;
            }

            if (! $this->ownColumnExists($resource, $field)) {
                continue;
            }

            $this->applyFilterValue($query, $field, $value);
        }
    }

    /**
     * Apply a single filter value. Supports:
     *   filter[field]=value          exact match
     *   filter[field][]=a&…[]=b     whereIn
     *   filter[field][op]=value      operator (eq, ne, gt, gte, lt, lte, like, in, notin, between)
     */
    private function applyFilterValue(Builder $query, string $field, mixed $value): void
    {
        if (! is_array($value)) {
            $query->where($field, $value);

            return;
        }

        if ($this->isList($value)) {
            $query->whereIn($field, $value);

            return;
        }

        foreach ($value as $op => $operand) {
            $op = strtolower((string) $op);

            $this->applyOperator($query, $field, $op, $operand);
        }
    }

    private function applyOperator(Builder $query, string $field, string $op, mixed $operand): void
    {
        switch ($op) {
            case 'eq':
            case '=':
                $query->where($field, $operand);
                break;
            case 'ne':
            case '!=':
                $query->where($field, '!=', $operand);
                break;
            case 'gt':
            case '>':
                $query->where($field, '>', $operand);
                break;
            case 'gte':
            case '>=':
                $query->where($field, '>=', $operand);
                break;
            case 'lt':
            case '<':
                $query->where($field, '<', $operand);
                break;
            case 'lte':
            case '<=':
                $query->where($field, '<=', $operand);
                break;
            case 'like':
            case 'contains':
                $query->where($field, 'like', '%'.$operand.'%');
                break;
            case 'starts_with':
                $query->where($field, 'like', $operand.'%');
                break;
            case 'ends_with':
                $query->where($field, 'like', '%'.$operand);
                break;
            case 'in':
                $query->whereIn($field, (array) $operand);
                break;
            case 'notin':
            case 'not_in':
                $query->whereNotIn($field, (array) $operand);
                break;
            case 'between':
                $query->whereBetween($field, (array) $operand);
                break;
            case 'null':
                $operand ? $query->whereNull($field) : $query->whereNotNull($field);
                break;
        }
    }

    private function isList(array $value): bool
    {
        return array_is_list($value);
    }

    private function applySort(Request $request, Builder $query, ResourceDefinition $resource): void
    {
        $sort = (string) $request->query('sort', '');
        $direction = strtolower((string) $request->query('direction', 'asc'));

        if ($sort === '' || ! in_array($sort, $resource->sortable, true)) {
            $sort = $this->primaryKeyOrDefault($resource);

            if ($sort === '') {
                return;
            }
        }

        if (! $this->ownColumnExists($resource, $sort)) {
            return;
        }

        $direction = $direction === 'desc' ? 'desc' : 'asc';
        $query->orderBy($sort, $direction);
    }

    private function applyTrashed(Request $request, Builder $query): void
    {
        $trashed = (string) $request->query('trashed', '');

        if ($trashed === 'with') {
            $query->withTrashed();
        } elseif ($trashed === 'only') {
            $query->onlyTrashed();
        }
    }

    private function ownColumnExists(ResourceDefinition $resource, string $field): bool
    {
        foreach ($resource->fields as $definition) {
            if ($definition->name === $field) {
                return true;
            }
        }

        return false;
    }

    private function primaryKeyOrDefault(ResourceDefinition $resource): string
    {
        return $resource->primaryKey;
    }
}
