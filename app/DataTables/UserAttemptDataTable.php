<?php

namespace App\DataTables;

use App\Models\UserAttempt;
use Illuminate\Database\Eloquent\Builder as QueryBuilder;
use Yajra\DataTables\EloquentDataTable;
use Yajra\DataTables\Html\Column;
use Yajra\DataTables\Services\DataTable;

class UserAttemptDataTable extends DataTable
{
    public function dataTable(QueryBuilder $query): EloquentDataTable
    {
        return (new EloquentDataTable($query))
            ->setRowClass(fn ($row) => 'row-'.$row->id)
            ->addColumn('status', function ($row) {
                $name = 'user_attempt';
                $badge = $row->status == 1 ? 'success' : 'danger';
                $statusText = $row->status == 1 ? 'Active' : 'Deactive';

                return '<button type="button"
                            onClick="statusFunction('.$row->id.', \''.$name.'\')"
                            class="shadow-none badge badge-light-'.$badge.' warning changestatus'.$row->id.' bs-tooltip"
                            data-toggle="tooltip" data-placement="top" title="Status">'.$statusText.'</button>';
            })
            ->addColumn('action', function ($row) {
                $name = 'user_attempt';
                $edit = route('user_attempt.edit', $row->id);

                return '<a href="'.$edit.'" class="action-btn btn-edit bs-tooltip me-2" data-toggle="tooltip" title="Edit">
                            <i data-feather="edit"></i>
                        </a>
                        <a href="javascript:void(0)" onClick="deleteFunction('.$row->id.', \''.$name.'\')"
                           class="action-btn btn-edit bs-tooltip delete'.$row->id.'" data-toggle="tooltip" title="Delete">
                            <i data-feather="trash-2"></i>
                        </a>';
            })
            ->rawColumns(['action', 'status'])
            ->setRowId('id');
    }

    public function query(UserAttempt $model): QueryBuilder
    {
        return $model->newQuery();
    }

    public function html()
    {
        return $this->builder()
            ->setTableId('user_attempt-table')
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
            Column::make('user_id')->title('User Id'),
            Column::make('topic_id')->title('Topic Id'),
            Column::make('started_at')->title('Started At'),
            Column::make('submitted_at')->title('Submitted At'),
            Column::make('time_taken_seconds')->title('Time Taken Seconds'),
            Column::make('total_questions')->title('Total Questions'),
            Column::make('attempted_questions')->title('Attempted Questions'),
            Column::make('correct_answers')->title('Correct Answers'),
            Column::make('wrong_answers')->title('Wrong Answers'),
            Column::make('skipped_answers')->title('Skipped Answers'),
            Column::make('total_marks')->title('Total Marks'),
            Column::make('obtained_marks')->title('Obtained Marks'),
            Column::make('percentage')->title('Percentage'),
            Column::make('result_status')->title('Result Status'),
            Column::computed('status'),
            Column::computed('action')->exportable(false)->printable(false)->width(60)->addClass('text-center'),
        ];
    }
}
