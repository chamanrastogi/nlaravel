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

            ->setRowClass(fn ($row) => 'users-'.$row->id)
            // STATUS BADGE (boolean: 0/1)

            ->addColumn('image', function (User $user) {
                $img = ! empty($user->photo) ? asset($user->photo) : url('upload/no_image.jpg');

                return '<img class="wd-100 rounded-circle"
                                                    src="'.$img.'"
                                                    alt="profile">';
            })

            ->addColumn('status', function ($row) {
                $name = 'users';
                $badge = $row->status == 1 ? 'danger' : 'success';
                $status = $row->status == 0 ? 'Active' : 'Deactive';

                return '<button type="button"
                            onClick="statusFunction(\''.$row->id.'\', \''.$name.'\')"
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
                onclick="deleteFunction(\''.$row->id.'\', \''.$name.'\')"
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
            ->order(function (QueryBuilder $query): void {
                $columnMap = [
                    0 => 'id',
                    2 => 'name',
                    3 => 'email',
                    4 => 'role',
                    5 => 'status',
                ];

                $orderColumn = (int) $this->request()->input('order.0.column', 0);
                $direction = strtolower((string) $this->request()->input('order.0.dir', 'asc')) === 'desc' ? 'desc' : 'asc';
                $column = $columnMap[$orderColumn] ?? 'id';

                $query->orderBy($column, $direction);
            })

            ->rawColumns(['image', 'status', 'role', 'action'])
            ->setRowId('id');
    }

    protected function applySearch(QueryBuilder $query, string $search): QueryBuilder
    {
        return $query->where(function (QueryBuilder $builder) use ($search): void {
            $builder->where('id', 'like', "%{$search}%")
                ->orWhere('name', 'like', "%{$search}%")
                ->orWhere('email', 'like', "%{$search}%")
                ->orWhere('role', 'like', "%{$search}%");
        });
    }

    /**
     * Get the query source of dataTable.
     */
    public function query(User $model): QueryBuilder
    {
        return $model->newQuery()->select(['id', 'name', 'email', 'role', 'status', 'photo', 'created_at']);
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
