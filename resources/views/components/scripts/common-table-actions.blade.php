@props([
    'deleteRoute' => null,
    'statusRoute' => null,
])


<script type="text/javascript">
    function deleteAllFunction(table) {
        var checkboxes = document.querySelectorAll('.mixed_child');
        var checkedValues = [];
        table = table.toLowerCase();

        checkboxes.forEach(function(checkbox) {
            if (checkbox.checked) {
                checkedValues.push(checkbox.value);
            }
        });

        if (checkedValues.length === 0) {
            toastr.warning("Please check at least one checkbox.");
        } else {
            var crf = '{{ csrf_token() }}';
            $.post("{{ $deleteRoute }}", {
                _token: crf,
                id: checkedValues,
                table: table
            }, function(data) {
                toastr.success("Selected items deleted successfully");
                checkedValues.forEach(function(val) {
                    console.log('.' + table + '-' + val);
                    document.querySelector('.' + table + '-' + val).remove();
                });
            });
        }
    }

   function statusFunction(id, table) {

    table = table.toLowerCase();

    Swal.fire({
        title: 'Are you sure?',
        text: 'You want to change the status!',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonText: 'Yes, Change it!',
        cancelButtonText: 'No, cancel!',
        reverseButtons: true
    }).then((result) => {

        if (!result.isConfirmed) {
            return;
        }

        $.ajax({
            url: "{{ $statusRoute }}",
            type: "POST",
            data: {
                _token: "{{ csrf_token() }}",
                id: id,
                table: table
            },

            success: function(data) {

              //  console.log('Status response:', data);

                const elems = document.querySelector(
                    `.warning.changestatus${id}`
                );

                if (!elems) {
                    console.error(
                        `Element not found: .warning.changestatus${id}`
                    );
                    return;
                }

                if (data.trim() === 'active') {

                    elems.classList.remove('badge-light-danger');
                    elems.classList.add('badge-light-success');
                    elems.innerText = 'Active';
                    toastr.success("Status Activated");
                    Swal.fire({
                        icon: 'success',
                        title: 'Status Changed!',
                        text: 'Status has been activated.',
                        confirmButtonText: 'OK'
                    });

                } else {

                    elems.classList.remove('badge-light-success');
                    elems.classList.add('badge-light-danger');
                    elems.innerText = 'Deactive';
                      toastr.warning("Status Deactivated");
                    Swal.fire({
                        icon: 'success',
                        title: 'Status Changed!',
                        text: 'Status has been deactivated.',
                        confirmButtonText: 'OK'
                    });
                }
            },

            error: function(xhr) {

                console.error(xhr.responseText);

                Swal.fire({
                    icon: 'error',
                    title: 'Error!',
                    text: 'Unable to change status.'
                });
            }
        });
    });
}

    function deleteFunction(id, table) {
        table = table.toLowerCase();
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
