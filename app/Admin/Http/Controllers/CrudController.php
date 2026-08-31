<?php

declare(strict_types=1);

namespace App\Admin\Http\Controllers;

use App\Admin\Actions\BulkAction;
use App\Admin\Actions\DeleteResourceAction;
use App\Admin\Actions\ForceDeleteResourceAction;
use App\Admin\Actions\RestoreResourceAction;
use App\Admin\Actions\StoreResourceAction;
use App\Admin\Actions\UpdateResourceAction;
use App\Admin\Http\Resources\ResourceRecordResource;
use App\Admin\Services\Crud\CrudService;
use App\Admin\Support\ApiResponse;
use App\Admin\Support\ResourceRegistry;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\StreamedResponse;

final class CrudController
{
    public function __construct(
        private readonly CrudService $crud,
        private readonly ResourceRegistry $registry,
        private readonly StoreResourceAction $storeAction,
        private readonly UpdateResourceAction $updateAction,
        private readonly DeleteResourceAction $deleteAction,
        private readonly RestoreResourceAction $restoreAction,
        private readonly ForceDeleteResourceAction $forceDeleteAction,
        private readonly BulkAction $bulkAction,
    ) {}

    public function index(Request $request, string $resource): JsonResponse
    {
        $definition = $this->registry->find($resource);
        $paginator = $this->crud->index($request, $definition);

        $records = $paginator->getCollection()->map(
            fn ($model) => (new ResourceRecordResource($model, $definition))->toArray($request),
        );

        return ApiResponse::collection($records, [
            'current_page' => $paginator->currentPage(),
            'per_page' => $paginator->perPage(),
            'total' => $paginator->total(),
            'last_page' => $paginator->lastPage(),
            'from' => $paginator->firstItem(),
            'to' => $paginator->lastItem(),
        ]);
    }

    public function show(Request $request, string $resource, int|string $id): JsonResponse
    {
        $definition = $this->registry->find($resource);
        $model = $this->crud->show($request, $definition, $id);

        return ApiResponse::success(new ResourceRecordResource($model, $definition));
    }

    public function store(Request $request, string $resource): JsonResponse
    {
        $definition = $this->registry->find($resource);
        $model = $this->storeAction->execute($request, $definition);

        return ApiResponse::success(new ResourceRecordResource($model, $definition), 'Resource created.', 201);
    }

    public function update(Request $request, string $resource, int|string $id): JsonResponse
    {
        $definition = $this->registry->find($resource);
        $model = $this->updateAction->execute($request, $definition, $id);

        return ApiResponse::success(new ResourceRecordResource($model, $definition), 'Resource updated.');
    }

    public function destroy(Request $request, string $resource, int|string $id): JsonResponse
    {
        $definition = $this->registry->find($resource);
        $type = $this->deleteAction->execute($definition, $id);

        return ApiResponse::success(null, "Resource {$type} deleted.");
    }

    public function restore(Request $request, string $resource, int|string $id): JsonResponse
    {
        $definition = $this->registry->find($resource);
        $this->restoreAction->execute($definition, $id);

        return ApiResponse::success(null, 'Resource restored.');
    }

    public function forceDelete(Request $request, string $resource, int|string $id): JsonResponse
    {
        $definition = $this->registry->find($resource);
        $this->forceDeleteAction->execute($definition, $id);

        return ApiResponse::success(null, 'Resource permanently deleted.');
    }

    public function bulkDelete(Request $request, string $resource): JsonResponse
    {
        $definition = $this->registry->find($resource);
        $ids = (array) $request->input('ids', []);
        $count = $this->bulkAction->delete($definition, $ids);

        return ApiResponse::success(['deleted' => $count], "{$count} resources deleted.");
    }

    public function bulkRestore(Request $request, string $resource): JsonResponse
    {
        $definition = $this->registry->find($resource);
        $count = $this->bulkAction->restore($definition, (array) $request->input('ids', []));

        return ApiResponse::success(['restored' => $count], "{$count} resources restored.");
    }

    public function bulkUpdate(Request $request, string $resource): JsonResponse
    {
        $definition = $this->registry->find($resource);
        $count = $this->bulkAction->update($definition, (array) $request->input('ids', []), (array) $request->input('data', []));

        return ApiResponse::success(['updated' => $count], "{$count} resources updated.");
    }

    public function export(Request $request, string $resource): StreamedResponse
    {
        $definition = $this->registry->find($resource);

        $max = (int) config('admin.pagination.max', 100);
        $request->merge(['per_page' => $max]);

        $paginator = $this->crud->index($request, $definition);
        $records = $paginator->getCollection();

        return response()->streamDownload(function () use ($records, $definition): void {
            $out = fopen('php://output', 'w');

            $fields = array_values(array_filter(
                $definition->fields,
                fn ($field) => ! in_array($field->name, $definition->hiddenFields(), true),
            ));

            fputcsv($out, array_map(fn ($field) => $field->name, $fields));

            foreach ($records as $record) {
                $values = [];
                foreach ($fields as $field) {
                    $value = $record->getAttribute($field->name);
                    $values[] = is_array($value) || is_object($value) ? json_encode($value) : $value;
                }

                fputcsv($out, $values);
            }

            fclose($out);
        }, "{$resource}.csv", ['Content-Type' => 'text/csv']);
    }
}
