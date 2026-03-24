<?php

namespace App\DataTables\Traits;

use Yajra\DataTables\EloquentDataTable;
use Yajra\DataTables\Html\Column;

trait SelectableDataTableTrait
{
    protected function getDataTableName(): string
    {
        return $this->dataTableName ?? 'datatable';
    }

    protected function addSelectableColumn(EloquentDataTable $dataTable): EloquentDataTable
    {
        $tableName = $this->getDataTableName();

        return $dataTable->addColumn('select', function ($row) use ($tableName) {
            return '<input type="checkbox" class="mixed_child" data-table="'.$tableName.'" value="'.$row->id.'">';
        });
    }

    protected function getSelectableColumn(): Column
    {
        $tableName = $this->getDataTableName();

        return Column::computed('select')
            ->title('<input type="checkbox" id="select-all-'.$tableName.'" onclick="toggleSelectAll(this)">')
            ->exportable(false)
            ->printable(false)
            ->orderable(false)
            ->searchable(false)
            ->width(30)
            ->addClass('text-center');
    }

    protected function rowClassForSelect($row): string
    {
        return $this->getDataTableName().'-'.$row->id;
    }
}
