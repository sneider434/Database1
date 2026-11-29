class CustomDataTable {
    constructor(id) {
        this.id = id;
        this.initializeDataTable();
    }

    initializeDataTable() {
        $(this.id).DataTable({
            responsive: true,
            lengthChange: true,
            autoWidth: false,
            columnDefs: [
                { targets: -1, orderable: false, searchable: false }
            ],
            language: {
                sLengthMenu: "Show _MENU_ entries",
                sEmptyTable: "No data available in table",
                sInfo: "Showing _START_ to _END_ of _TOTAL_ entries",
                sInfoEmpty: "Showing 0 to 0 of 0 entries",
                sSearch: "Search:",
                sZeroRecords: "No matching records found",
                sInfoFiltered: "(filtered from _MAX_ total entries)",
                oPaginate: {
                    sFirst: "First",
                    sPrevious: "Previous",
                    sNext: "Next",
                    sLast: "Last"
                }
            }
        });
    }
}

$(document).ready(function () {
    if ($('#example1').length) {
        new CustomDataTable('#example1');
    }

    // Status toggle: saves to the database as soon as it changes
    $(document).on('change', '.toggle-class', function () {
        var $input = $(this);
        var checked = $input.prop('checked');
        var url = $input.data('url');

        if (!url) {
            console.error('The toggle has no data-url attribute');
            return;
        }

        $.ajax({
            type: 'POST',
            dataType: 'json',
            url: url,
            headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
            data: {
                id: $input.data('id'),
                status: checked ? 1 : 0
            },
            success: function () {
                Swal.fire({
                    toast: true,
                    position: 'top-end',
                    icon: 'success',
                    title: 'Status updated',
                    showConfirmButton: false,
                    timer: 1500
                });
            },
            error: function (xhr) {
                // Put the toggle back (true = without firing "change")
                $input.bootstrapToggle(checked ? 'off' : 'on', true);
                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: (xhr.responseJSON && (xhr.responseJSON.error || xhr.responseJSON.message))
                        || 'The status could not be changed.'
                });
            }
        });
    });
});
