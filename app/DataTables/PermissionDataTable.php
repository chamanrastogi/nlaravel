<?php

namespace App\DataTables;

use App\DataTables\Traits\SelectableDataTableTrait;
use Illuminate\Database\Eloquent\Builder as QueryBuilder;
use Spatie\Permission\Models\Permission;
use Yajra\DataTables\EloquentDataTable;
use Yajra\DataTables\Html\Builder as HtmlBuilder;
use Yajra\DataTables\Html\Column;
use Yajra\DataTables\Services\DataTable;

class PermissionDataTable extends DataTable
{
    use SelectableDataTableTrait;

    protected string $dataTableName = 'permission';

    /**
     * Build the DataTable class.
     */
    public function dataTable(QueryBuilder $query): EloquentDataTable
    {
        return $this->addSelectableColumn((new EloquentDataTable($query))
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
            ->rawColumns(['select', 'action'])
            ->setRowId('id')
        );
    }

    /**
     * Get the query source.
     */
    public function query(Permission $model): QueryBuilder
    {
        return $model->select('id', 'name', 'group_name', 'created_at');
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
                'lengthMenu' => [10, 25, 50, 100],
                'drawCallback' => 'function() { feather.replace(); }',

                'dom' => "<'dt--top-section'<'row'
                    <'col-md-6'lB>
                    <'col-md-6'f>
                >>
                <'table-responsive'tr>
                <'dt--bottom-section d-flex justify-content-between'
                    <'dt--pages-count'i>
                    <'dt--pagination'p>
                >",

                'buttons' => [
                    ['extend' => 'copy',  'className' => 'btn btn-sm btn-light'],
                    ['extend' => 'csv',   'className' => 'btn btn-sm btn-light'],
                    ['extend' => 'excel', 'className' => 'btn btn-sm btn-light'],
                    ['extend' => 'print', 'className' => 'btn btn-sm btn-light'],
                ],

                'oLanguage' => [
                    'oPaginate' => [
                        'sPrevious' => '<i data-feather="arrow-left"></i>',
                        'sNext' => '<i data-feather="arrow-right"></i>',
                    ],
                    'sInfo' => 'Showing page _PAGE_ of _PAGES_',
                    'sSearch' => '<i data-feather="search"></i>',
                    'sSearchPlaceholder' => 'Search...',
                    'sLengthMenu' => 'Results : _MENU_',
                ],
            ]);
    }

    /**
     * Columns definition.
     */
    public function getColumns(): array
    {
        return [
            $this->getSelectableColumn(),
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
        return 'Permissions_'.now()->format('YmdHis');
    }
}
