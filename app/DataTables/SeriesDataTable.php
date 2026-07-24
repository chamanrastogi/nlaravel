<?php

namespace App\DataTables;

use App\Models\Series;
use Illuminate\Database\Eloquent\Builder as QueryBuilder;
use Yajra\DataTables\EloquentDataTable;
use Yajra\DataTables\Html\Column;
use Yajra\DataTables\Services\DataTable;

class SeriesDataTable extends DataTable
{
    public const BADGE = [
        'success',
        'secondary',
        'warning',
        'primary',
        'danger',
        'info',
    ];

    public function dataTable(QueryBuilder $query): EloquentDataTable
    {
        return (new EloquentDataTable($query))

            ->setRowClass(fn ($row) => 'row-' . $row->id)

            ->addColumn('course_name', function ($row) {

                $badge = self::BADGE[array_rand(self::BADGE)];

                return '<span class="badge badge-light-' . $badge . '">'
                    . optional($row->course)->name
                    . '</span>';
            })

            ->editColumn('price', function ($row) {

                return '₹' . number_format($row->price, 2);
            })

            ->editColumn('sale_price', function ($row) {

                return $row->sale_price
                    ? '₹' . number_format($row->sale_price, 2)
                    : '-';
            })

            ->editColumn('is_free', function ($row) {

                $badge = $row->is_free ? 'success' : 'danger';
                $text = $row->is_free ? 'Free' : 'Paid';

                return '<span class="badge badge-light-' . $badge . '">'
                    . $text .
                    '</span>';
            })

            ->editColumn('starts_at', function ($row) {

                return $row->starts_at
                    ? date('d M Y', strtotime($row->starts_at))
                    : '-';
            })

            ->editColumn('ends_at', function ($row) {

                return $row->ends_at
                    ? date('d M Y', strtotime($row->ends_at))
                    : '-';
            })

            ->addColumn('status', function ($row) {

                $name = 'series';

                $badge = $row->status
                    ? 'success'
                    : 'danger';

                $statusText = $row->status
                    ? 'Active'
                    : 'Deactive';

                return '<button type="button"
                            onClick="statusFunction(' . $row->id . ', \'' . $name . '\')"
                            class="shadow-none badge badge-light-' . $badge . ' warning changestatus' . $row->id . ' bs-tooltip"
                            data-toggle="tooltip"
                            data-placement="top"
                            title="Status">'
                    . $statusText .
                    '</button>';
            })

            ->addColumn('action', function ($row) {

                $name = 'series';

                $edit = route('series.edit', $row->id);

                return '
                    <a href="' . $edit . '"
                       class="action-btn btn-edit bs-tooltip me-2"
                       data-toggle="tooltip"
                       title="Edit">
                        <i data-feather="edit"></i>
                    </a>

                    <a href="javascript:void(0)"
                       onClick="deleteFunction(' . $row->id . ', \'' . $name . '\')"
                       class="action-btn btn-edit bs-tooltip delete' . $row->id . '"
                       data-toggle="tooltip"
                       title="Delete">
                        <i data-feather="trash-2"></i>
                    </a>
                ';
            })

            ->rawColumns([
                'course_name',
                'is_free',
                'status',
                'action',
            ])

            ->setRowId('id');
    }

    public function query(Series $model): QueryBuilder
    {
        return $model
            ->with('course')
            ->newQuery();
    }

    public function html()
    {
        return $this->builder()
            ->setTableId('series-table')

            ->columns($this->getColumns())

            ->minifiedAjax()

            ->orderBy(0, 'desc')

            ->parameters([
                'processing' => true,
                'serverSide' => true,

                'drawCallback' => 'function() {
                    feather.replace();
                }',

                'dom' => "
                    <'dt--top-section'
                        <'row'
                            <'col-md-6'lB>
                            <'col-md-6'f>
                        >
                    >
                    <'table-responsive'tr>
                    <'dt--bottom-section d-flex justify-content-between'
                        <'dt--pages-count'i>
                        <'dt--pagination'p>
                    >
                ",

                'buttons' => [
                    [
                        'extend' => 'copy',
                        'className' => 'btn btn-sm btn-light',
                    ],
                    [
                        'extend' => 'csv',
                        'className' => 'btn btn-sm btn-light',
                    ],
                    [
                        'extend' => 'excel',
                        'className' => 'btn btn-sm btn-light',
                    ],
                    [
                        'extend' => 'print',
                        'className' => 'btn btn-sm btn-light',
                    ],
                ],

                'oLanguage' => [

                    'oPaginate' => [
                        'sPrevious' => '<i data-feather="arrow-left"></i>',
                        'sNext' => '<i data-feather="arrow-right"></i>',
                    ],

                    'sSearch' => '<i data-feather="search"></i>',

                    'sSearchPlaceholder' => 'Search...',

                    'sLengthMenu' => 'Results : _MENU_',
                ],
            ]);
    }

    public function getColumns(): array
    {
        return [

            Column::make('id')
                ->title('Id'),

            Column::make('name')
                ->title('Series Name'),

            Column::make('course_name')
                ->title('Course'),

            Column::make('slug')
                ->title('Slug'),

            Column::make('price')
                ->title('Price'),

            Column::make('sale_price')
                ->title('Sale Price'),

            Column::make('is_free')
                ->title('Type'),

            Column::make('starts_at')
                ->title('Starts At'),

            Column::make('ends_at')
                ->title('Ends At'),

            Column::computed('status')
                ->title('Status'),

            Column::computed('action')
                ->exportable(false)
                ->printable(false)
                ->width(80)
                ->addClass('text-center'),
        ];
    }
}
