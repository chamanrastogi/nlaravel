<?php

namespace App\DataTables;

use App\Models\Question;
use Illuminate\Database\Eloquent\Builder as QueryBuilder;
use Yajra\DataTables\EloquentDataTable;
use Yajra\DataTables\Html\Column;
use Yajra\DataTables\Services\DataTable;

class QuestionDataTable extends DataTable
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
            ->setRowClass(fn ($row) => 'row-'.$row->id)
            ->addColumn('status', function ($row) {
                $name = 'questions';
                $badge = $row->status == 1 ? 'success' : 'danger';
                $statusText = $row->status == 1 ? 'Active' : 'Deactive';

                return '<button type="button"
                            onClick="statusFunction('.$row->id.', \''.$name.'\')"
                            class="shadow-none badge badge-light-'.$badge.' warning changestatus'.$row->id.' bs-tooltip"
                            data-toggle="tooltip" data-placement="top" title="Status">'.$statusText.'</button>';
            })
            ->addColumn('quetype_name', function ($row) {
                 $badge = BADGE[array_rand(self::BADGE)];
                return '<span class="badge badge-light-' . $badge . '">'
                    . optional($row->queType)->name
                    . '</span>';
            })
             ->addColumn('image', function ($row) {
                $imagePath = $row->image ? asset($row->image) : asset('upload/no_image.jpg'); // Fallback to a default image if $row->image is null
                return '<img src="' . $imagePath . '" alt="' . $row->name . '" width="50" height="50">';
            })
            ->addColumn('action', function ($row) {
                $name = 'questions';
                $edit = route('questions.edit', $row->id);

                return '<a href="'.$edit.'" class="action-btn btn-edit bs-tooltip me-2" data-toggle="tooltip" title="Edit">
                            <i data-feather="edit"></i>
                        </a>
                        <a href="javascript:void(0)" onClick="deleteFunction('.$row->id.', \''.$name.'\')"
                           class="action-btn btn-edit bs-tooltip delete'.$row->id.'" data-toggle="tooltip" title="Delete">
                            <i data-feather="trash-2"></i>
                        </a>';
            })
            ->rawColumns(['action', 'status','quetype_name','image'])
            ->setRowId('id');
    }

    public function query(Question $model): QueryBuilder
    {
        return $model->with('topic:id,name', 'queType:id,name')->newQuery();
    }

    public function html()
    {
        return $this->builder()
            ->setTableId('question-table')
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
            Column::make('topic.name')->title('Topic'),
            Column::make('quetype_name')->title('Question Type'),
            Column::make('name')->title('Name'),
            Column::make('image')->title('Image'),
            Column::make('marks')->title('Marks'),

            Column::computed('status'),
            Column::computed('action')->exportable(false)->printable(false)->width(60)->addClass('text-center'),
        ];
    }
}
