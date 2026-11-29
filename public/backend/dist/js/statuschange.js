$(document).on('change', '.toggle-class', function () {
    let status = $(this).prop('checked') ? 1 : 0;
    let id = $(this).data('id');
    let type = $(this).data('type');

    let url = type === 'event' ? '/changestateevent' : '/changestateattendee';

    $.ajax({
        type: 'POST',
        dataType: 'json',
        url: url,
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        },
        data: {
            status: status,
            id: id
        },
        success: function (data) {
            console.log('Estado actualizado:', data);
        },
        error: function (xhr) {
            console.error('Error al cambiar estado:', xhr.responseText);
        }
    });
});
