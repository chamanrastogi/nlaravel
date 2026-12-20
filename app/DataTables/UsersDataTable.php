<?php

namespace App\DataTables;

use App\Models\User;
use Illuminate\Database\Eloquent\Builder as QueryBuilder;
use Yajra\DataTables\EloquentDataTable;
use Yajra\DataTables\Html\Column;
use Yajra\DataTables\Services\DataTable;

class UsersDataTable extends DataTable
{
    /**
     * Build the DataTable class.
     *
     * @param  QueryBuilder  $query  Results from query() method.
     */
    public function dataTable(QueryBuilder $query): EloquentDataTable
    {
        return (new EloquentDataTable($query))

            ->setRowClass(fn ($row) => 'User-'.$row->id)
            ->addColumn('checkbox', function ($row) {
                return '<span class="form-check form-check-primary">
                            <input class="form-check-input mixed_child" value="'.$row->id.'" type="checkbox">
                        </span>';
            })

            ->addColumn('image', function (User $user) {
                $img = ! empty($user->photo) || file_exists(asset($user->photo)) ? asset($user->photo) : url('upload/no_image.jpg');

                return '<img class="wd-100 rounded-circle"
                                                    src="'.$img.'"
                                                    alt="profile">';
            })

            ->addColumn('status', function ($row) {
                $name = 'users';
                 $badge = $row->status == 1 ? 'danger' : 'success';
                $status = $row->status == 0 ? 'Active' : 'Deactive';


                return '<button type="button"
                            onClick="statusFunction('.$row->id.', \''.$name.'\')"
                            class="shadow-none badge badge-light-'.$badge.' warning changestatus'.$row->id.' bs-tooltip"
                            data-toggle="tooltip" data-placement="top" title="Status"
                            data-original-title="Status">'.$status.'</button>';
            })

            ->addColumn('role', function ($row) {
                $colors = [
                    'admin' => 'success',
                    'user' => 'warning',
                ];
                $label = ucfirst(str_replace('_', ' ', $row->role));

                return '<span class="shadow-none badge badge-'.($colors[$row->role] ?? 'secondary').'">'.
                    $label.
                    '</span>';
            })

            // ACTION BUTTONS
            ->addColumn('action', function ($row) {
                $name = 'users';
                $edit = route('edit.admin', $row->id);

                // Start with Edit button
                $html = '
                <a href="'.$edit.'" class="action-btn btn-edit me-2" title="Edit">
                <i data-feather="edit"></i>
                </a>
                ';

                // Add Delete button only if ID is not 1
                if ($row->id != 1) {
                    $html .= '
            <a href="javascript:void(0)"
                onclick="deleteFunction('.$row->id.', \''.$name.'\')"
                class="action-btn btn-edit text-danger"
                title="Delete">
                <i data-feather="trash-2"></i>
            </a>
        ';
                } else {
                    $html .= '
            <a href="javascript:void(0)"
                class="action-btn btn-edit text-danger"
                title="Delete">
                <i data-feather="trash-2"></i>
            </a>
        ';
                }

                return $html;
            })

            ->rawColumns(['checkbox', 'image', 'status', 'role', 'action'])
            ->setRowId('id');
    }

    /**
     * Get the query source of dataTable.
     */
    public function query(User $model): QueryBuilder
    {
        return $model->newQuery();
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
                'lengthMenu' => [10, 25, 50, 100],
                'drawCallback' => 'function() {
                    feather.replace();
                    $("#select-all").on("click", function() {
                        $(".mixed_child").prop("checked", this.checked);
                    });
                }',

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
     * Get the dataTable columns definition.
     */
    public function getColumns(): array
    {
        return [
            Column::computed('checkbox')
                ->title('<input type="checkbox" id="select-all" class="form-check-input">')
                ->exportable(false)
                ->printable(false)
                ->width(10)
                ->addClass('text-center'),
            Column::make('id'),
            Column::computed('image')->title('Avatar'),
            Column::make('name'),
            Column::make('email'),
            Column::computed('role')->title('User Role'),
            Column::computed('status')->title('Status'),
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
        return 'Users_'.date('YmdHis');
    }
}
