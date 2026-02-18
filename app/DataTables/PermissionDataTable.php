<?php

namespace App\DataTables;

use App\Models\Permission;
use Illuminate\Database\Eloquent\Builder as QueryBuilder;
use Yajra\DataTables\EloquentDataTable;
use Yajra\DataTables\Html\Builder as HtmlBuilder;
use Yajra\DataTables\Html\Column;
use Yajra\DataTables\Services\DataTable;

class PermissionDataTable extends DataTable
{
    /**
     * Build the DataTable class.
     */
    public function dataTable(QueryBuilder $query): EloquentDataTable
    {
        $search = trim((string) $this->request()->input('search.value', ''));
        $totalRecords = (clone $query)->count();

        if ($search !== '') {
            $query = $this->applySearch($query, $search);
        }

        $filteredRecords = $search === '' ? $totalRecords : (clone $query)->count();

        return (new EloquentDataTable($query))
            ->setTotalRecords($totalRecords)
            ->setFilteredRecords($filteredRecords)
            ->skipAutoFilter()
            ->addIndexColumn() // SL column
            ->editColumn('name', fn ($row) => $row->name ?: '-')
            ->editColumn('group_name', fn ($row) => $row->group_name ?: '-')
            ->addColumn('action', function ($permission) {

                return '
                <form method="POST" action="'.route('permission.destroy', $permission->id).'" class="d-inline">
                    '.csrf_field().method_field('DELETE').'

                    <a href="'.route('permission.edit', $permission->id).'"
                        class="action-btn btn-edit me-2"
                        title="Edit">
                        <i data-feather="edit"></i>
                    </a>

                    <button type="submit"
                        onclick="return confirm(\'Are you sure?\')"
                        class="btn btn-inverse-light border-0 bg-white">
                        <i data-feather="trash-2"></i>
                    </button>
                </form>';
            })
            ->order(function (QueryBuilder $query): void {
                $columnMap = [
                    1 => 'name',
                    2 => 'group_name',
                ];

                $orderColumn = (int) $this->request()->input('order.0.column', 1);
                $direction = strtolower((string) $this->request()->input('order.0.dir', 'asc')) === 'desc' ? 'desc' : 'asc';
                $column = $columnMap[$orderColumn] ?? 'name';

                $query->orderBy($column, $direction);
            })
            ->rawColumns(['action'])
            ->setRowId('id');
    }

    protected function applySearch(QueryBuilder $query, string $search): QueryBuilder
    {
        return $query->where(function (QueryBuilder $builder) use ($search): void {
            $builder->where('id', 'like', "%{$search}%")
                ->orWhere('name', 'like', "%{$search}%")
                ->orWhere('group_name', 'like', "%{$search}%");
        });
    }

    /**
     * Get the query source.
     */
    public function query(Permission $model): QueryBuilder
    {
        return $model->newQuery()->select(['id', 'name', 'group_name', 'created_at']);
    }

    /**
     * HTML Builder.
     */
    public function html(): HtmlBuilder
    {
        return $this->builder()
            ->setTableId('permission-table')
            ->columns($this->getColumns())
            ->minifiedAjax()
            ->orderBy(0, 'asc')

            ->parameters([
                'processing' => true,
                'serverSide' => true,
                'pageLength' => 10,
                'lengthMenu' => [[10, 25, 50, 100], [10, 25, 50, 100]],

                'drawCallback' => 'function () {
                    feather.replace();
                }',

                'dom' => "<'dt--top-section'<'row'
                        <'col-md-6 d-flex align-items-center'lB>
                        <'col-md-6 d-flex justify-content-end'f>
                    >>".
                    "<'table-responsive'tr>".
                    "<'dt--bottom-section d-flex justify-content-between'
                        <'dt--info'i>
                        <'dt--pagination'p>
                    >",

                'buttons' => [
                    ['extend' => 'copy',  'className' => 'btn btn-sm btn-light'],
                    ['extend' => 'csv',   'className' => 'btn btn-sm btn-light'],
                    ['extend' => 'excel', 'className' => 'btn btn-sm btn-light'],
                    ['extend' => 'print', 'className' => 'btn btn-sm btn-light'],
                ],

                'language' => [
                    'info' => 'Showing _START_ to _END_ of _TOTAL_ entries',
                    'infoEmpty' => 'Showing 0 to 0 of 0 entries',
                    'infoFiltered' => '(filtered from _MAX_ total entries)',
                    'lengthMenu' => 'Show _MENU_ entries',
                    'search' => '',
                    'searchPlaceholder' => 'Search...',
                    'paginate' => [
                        'previous' => '<i data-feather="arrow-left"></i>',
                        'next' => '<i data-feather="arrow-right"></i>',
                    ],
                ],
            ]);
    }

    /**
     * Columns definition.
     */
    public function getColumns(): array
    {
        return [
            Column::computed('DT_RowIndex')
                ->title('SL')
                ->width(50)
                ->searchable(false)
                ->orderable(false),

            Column::make('name')->title('Permission Name'),
            Column::make('group_name')->title('Group'),

            Column::computed('action')
                ->exportable(false)
                ->printable(false)
                ->width(120)
                ->addClass('text-center'),
        ];
    }

    /**
     * Export filename.
     */
    protected function filename(): string
    {
        return 'Permissions_' . now()->format('YmdHis');
    }
}
