$(document).ready(function () {

    // APROBAR
    $(document).on('click', '.btn-aprobar', function () {
        let id = $(this).data('id');


        $.post('index.php?page=aprobar', {
            id: id
        }, function (res) {

            if (res.success) {
                alert('Solicitud aprobada');
                location.reload();
            } else {
                alert(res.error);
            }

        }, 'json');
    });

    // RECHAZAR
    $(document).on('click', '.btn-rechazar', function () {
        let id = $(this).data('id');

        $.post('index.php?page=rechazar', {
            id: id
        }, function (response) {
            let res = JSON.parse(response);

            if (res.success) {
                alert('Solicitud rechazada');
                location.reload();
            } else {
                alert(res.error);
            }
        });
    });

});