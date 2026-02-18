<?php

namespace App\DataTables;

use App\Models\ImagePresets;
use Illuminate\Database\Eloquent\Builder as QueryBuilder;
use Illuminate\Support\Str;
use Yajra\DataTables\EloquentDataTable;
use Yajra\DataTables\Html\Column;
use Yajra\DataTables\Services\DataTable;

class ImagePresetsDataTable extends DataTable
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
            ->setRowClass(function ($row) {
                return 'country-'.$row->id;
            })
            ->addColumn('code', function ($row) {
                $name = Str::headline($row->name);

                return $name;
            })
            ->addColumn('status', function ($row) {
                $name = 'imagepresets';
                $badge = $row->status == 1 ? 'danger' : 'success';
                $status = $row->status == 0 ? 'Active' : 'Deactive';

                return '<button type="button"
                            onClick="statusFunction(\''.$row->id.'\', \''.$name.'\')"
                            class="shadow-none badge badge-light-'.$badge.' warning changestatus'.$row->id.' bs-tooltip"
                            data-toggle="tooltip" data-placement="top" title="Status"
                            data-original-title="Status">'.$status.'</button>';
            })
            // Action column (edit + delete only)
            ->addColumn('action', function ($row) {
                $name = 'imagepresets';
                $edit = route('image_preset.edit', $row->id);

                return
                    '<a href="'.$edit.'"
                        class="action-btn btn-edit bs-tooltip me-2"
                        data-toggle="tooltip" data-placement="top" title="Edit"
                        data-bs-original-title="Edit">
                        <i data-feather="edit"></i>
                    </a>'
                    .' <a href="javascript:void(0)"
                       onClick="deleteFunction(\''.$row->id.'\', \''.$name.'\')"
                        class="action-btn btn-edit bs-tooltip me-2 delete'.$row->id.'"
                        data-toggle="tooltip" data-placement="top" title="Delete"
                        data-bs-original-title="Delete">
                        <i data-feather="trash-2"></i>
                    </a>';
            })
            ->order(function (QueryBuilder $query): void {
                $columnMap = [
                    0 => 'id',
                    1 => 'name',
                    3 => 'width',
                    4 => 'height',
                    5 => 'status',
                ];

                $orderColumn = (int) $this->request()->input('order.0.column', 0);
                $direction = strtolower((string) $this->request()->input('order.0.dir', 'asc')) === 'desc' ? 'desc' : 'asc';
                $column = $columnMap[$orderColumn] ?? 'id';

                $query->orderBy($column, $direction);
            })
            ->rawColumns(['code', 'action', 'status'])
            ->setRowId('id');
    }

    protected function applySearch(QueryBuilder $query, string $search): QueryBuilder
    {
        return $query->where(function (QueryBuilder $builder) use ($search): void {
            $builder->where('id', 'like', "%{$search}%")
                ->orWhere('name', 'like', "%{$search}%")
                ->orWhere('width', 'like', "%{$search}%")
                ->orWhere('height', 'like', "%{$search}%");
        });
    }

    /**
     * Get the query source of dataTable.
     */
    public function query(ImagePresets $model): QueryBuilder
    {
        return $model->newQuery()->select(['id', 'name', 'width', 'height', 'status', 'created_at']);
    }

    /**
     * Optional method if you want to use the html builder.
     */
    public function html()
    {
        return $this->builder()
            ->setTableId('proxytype-table')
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
     * Get the dataTable columns definition.
     */
    public function getColumns(): array
    {
        return [
            Column::make('id'),
            Column::make('name')->title('Name'),
            Column::computed('code')->title('Code name'),
            Column::make('width')->title('Width'),
            Column::make('height')->title('height'),
            Column::computed('status'),
            Column::computed('action')
                ->exportable(false)
                ->printable(false)
                ->width(60)
                ->addClass('text-center'),
        ];
    }

    /**
     * Get the filename for export.
     */
    protected function filename(): string
    {
        return 'ImagePresets_'.date('YmdHis');
    }
}
