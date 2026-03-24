@props([
    'deleteRoute' => null,
    'statusRoute' => null,
])


<script type="text/javascript">
    function toggleSelectAll(source) {
        var table = source.closest('.dataTables_wrapper')?.querySelector('table')?.id || null;

        var checkboxes = Array.from(document.querySelectorAll('.mixed_child'))
            .filter((el) => !table || el.closest('table')?.id === table);

        checkboxes.forEach(function (checkbox) {
            checkbox.checked = source.checked;
        });
    }

    function getSelectedIds(table) {
        var selected = Array.from(document.querySelectorAll('.mixed_child[data-table="' + table + '"]:checked')).map(function (checkbox) {
            return checkbox.value;
        });

        if (selected.length === 0) {
            // fallback: choose any checked row when table name mismatch happens
            selected = Array.from(document.querySelectorAll('.mixed_child:checked')).map(function (checkbox) {
                return checkbox.value;
            });
        }

        return selected;
    }

    function getTableNameForSelection(table) {
        if (document.querySelector('.mixed_child[data-table="' + table + '"]:checked')) {
            return table;
        }

        var firstChecked = document.querySelector('.mixed_child:checked');
        return firstChecked ? firstChecked.getAttribute('data-table') : table;
    }

    function deleteAllFunction(table) {

        var checkedValues = getSelectedIds(table);
        var actualTable = getTableNameForSelection(table);
            console.log(actualTable);
        if (!Array.isArray(checkedValues) || checkedValues.length === 0) {
            toastr.warning("Please check at least one row before deleting.");
            return;
        }

        Swal.fire({
            title: 'Delete selected records?',
            text: 'This operation is irreversible. Do you want to continue?',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: 'Yes, delete',
            cancelButtonText: 'Cancel',
            reverseButtons: true
        }).then((result) => {
            if (result.isConfirmed) {
                var _token = '{{ csrf_token() }}';

                $.ajax({
                    url: "{{ $deleteRoute }}",
                    method: 'POST',
                    dataType: 'json',
                    data: {
                        _token: _token,
                        id: checkedValues,
                        table: actualTable
                    },
                    success: function (data) {
                        if (data.success) {
                            checkedValues.forEach(function (id) {
                                // remove row by class name collectible from trait
                                var row = document.querySelector('.' + actualTable + '-' + id);
                                if (row) {
                                    row.remove();
                                }
                            });

                            toastr.success(data.message || 'Selected rows deleted successfully.');
                        } else {
                            toastr.error(data.message || 'Unable to delete selected rows. Please try again.');
                        }
                    },
                    error: function (xhr, status, error) {
                        console.error('Delete error:', error, xhr.responseText);
                        toastr.error('Unable to delete selected rows. Please try again.');
                    }
                });
            }
        });
    }

    function statusFunction(id, table) {
        const swalWithBootstrapButtons = Swal.mixin({
            customClass: {
                confirmButton: 'btn btn-success',
                cancelButton: 'btn btn-danger'
            },
            buttonsStyling: false
        });

        Swal.fire({
            title: 'Are you sure?',
            text: "You want to change the status!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: 'Yes, Change it!',
            cancelButtonText: 'No, cancel!',
            reverseButtons: true
        }).then((result) => {
            if (result.isConfirmed) {
                var crf = '{{ csrf_token() }}';
                $.post("{{ $statusRoute }}", {
                    _token: crf,
                    id: id,
                    table: table
                }, function(data) {
                    var elems = document.querySelector('.warning.changestatus' + id);
                    if (data == 'active') {
                        elems.classList.remove("badge-light-danger");
                        elems.classList.add("badge-light-success");
                        elems.innerText = 'Active';
                        toastr.success("Status Activated");
                    } else {
                        elems.classList.remove("badge-light-success");
                        elems.classList.add("badge-light-danger");
                        elems.innerText = 'Deactive';
                        toastr.warning("Status Deactivated");
                    }
                });
            }
        });
    }

    function deleteFunction(id, table) {
        const swalWithBootstrapButtons = Swal.mixin({
            customClass: {
                confirmButton: 'btn btn-success',
                cancelButton: 'btn btn-danger'
            },
            buttonsStyling: false
        });

        Swal.fire({
            title: 'Are you sure?',
            text: "You won't be able to revert this!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: 'Yes, delete it!',
            cancelButtonText: 'No, cancel!',
            reverseButtons: true
        }).then((result) => {
            if (result.isConfirmed) {
                var crf = '{{ csrf_token() }}';
                $.post("{{ $deleteRoute }}", {
                    _token: crf,
                    id: id,
                    table: table
                }, function(data) {
                    console.log(`.${table}-${id}`);
                    document.querySelector(`.${table}-${id}`).remove();
                    toastr.success(table + " " + id + " Deleted");
                });
            }
        });
    }
</script>
