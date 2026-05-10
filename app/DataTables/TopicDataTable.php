<?php

namespace App\DataTables;

use App\Models\Topic;
use Illuminate\Database\Eloquent\Builder as QueryBuilder;
use Yajra\DataTables\EloquentDataTable;
use Yajra\DataTables\Html\Column;
use Yajra\DataTables\Services\DataTable;

class TopicDataTable extends DataTable
{
     public const BADGE = [
        'success',
        'secondary',
        'warning',
        'primary',
    ];
    public function dataTable(QueryBuilder $query): EloquentDataTable
    {
        return (new EloquentDataTable($query))
            ->setRowClass(fn($row) => 'row-' . $row->id)
            ->addColumn('status', function ($row) {
                $name = 'topics';
                $badge = $row->status == 1 ? 'success' : 'danger';
                $statusText = $row->status == 1 ? 'Active' : 'Deactive';

                return '<button type="button"
                            onClick="statusFunction(' . $row->id . ', \'' . $name . '\')"
                            class="shadow-none badge badge-light-' . $badge . ' warning changestatus' . $row->id . ' bs-tooltip"
                            data-toggle="tooltip" data-placement="top" title="Status">' . $statusText . '</button>';
            })
            ->addColumn('series_name', function ($row) {
                  $badge = BADGE[array_rand(self::BADGE)];
                return '<span class="badge badge-light-' . $badge . '">'
                    . optional($row->series)->name
                    . '</span>';

            })
            ->addColumn('info', function ($row) {
                return "<strong class='text-info'>Starts at:</strong> " . ($row->starts_at ? $row->starts_at->format('d, M Y H:i:s') : '') .
                       "<br><strong class='text-danger'>Ends at:</strong> " . ($row->ends_at ? $row->ends_at->format('d, M Y H:i:s') : '');
            })

            ->addColumn('action', function ($row) {
                $name = 'topics';
                $edit = route('topics.edit', $row->id);

                return '<a href="' . $edit . '" class="action-btn btn-edit bs-tooltip me-2" data-toggle="tooltip" title="Edit">
                            <i data-feather="edit"></i>
                        </a>
                        <a href="javascript:void(0)" onClick="deleteFunction(' . $row->id . ', \'' . $name . '\')"
                           class="action-btn btn-edit bs-tooltip delete' . $row->id . '" data-toggle="tooltip" title="Delete">
                            <i data-feather="trash-2"></i>
                        </a>';
            })
            ->rawColumns(['action', 'status', 'info', 'series_name'])
            ->setRowId('id');
    }

    public function query(Topic $model): QueryBuilder
    {
        return $model->with('series:id,name')->newQuery();
    }

    public function html()
    {
        return $this->builder()
            ->setTableId('topic-table')
            ->columns($this->getColumns())
            ->minifiedAjax()
            ->orderBy(0, 'asc')
            ->parameters([
                'processing' => true,
                'serverSide' => true,
                'drawCallback' => 'function() { feather.replace(); }',
                'dom' => " <'dt--top-section'<'row'<'col-md-6'lB><'col-md-6'f>>><'table-responsive'tr><'dt--bottom-section d-flex justify-content-between'<'dt--pages-count'i><'dt--pagination'p>>",
                'buttons' => [
                    ['extend' => 'copy', 'className' => 'btn btn-sm btn-light'],
                    ['extend' => 'csv',  'className' => 'btn btn-sm btn-light'],
                    ['extend' => 'excel', 'className' => 'btn btn-sm btn-light'],
                    ['extend' => 'print', 'className' => 'btn btn-sm btn-light'],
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
            Column::make('id')->title('Id'),
            Column::make('series_name')->title('Series'),
            Column::make('slug')->title('Slug'),
            Column::make('duration_minutes')->title('Duration Minutes'),
            Column::make('info')->title('Info'),
            Column::make('passing_marks')->title('Passing Marks'),
            Column::make('total_questions')->title('Total Questions'),
            Column::computed('status'),
            Column::computed('action')->exportable(false)->printable(false)->width(60)->addClass('text-center'),
        ];
    }
}
