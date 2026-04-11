$(document).ready(function () {

    // APROBAR
    $(document).on('click', '.btn-aprobar', function () {
        let id_solicitud = $(this).data('id');
        let taller_id = $(this).data('taller')
        


        $.post('index.php', {
            option : 'aprobar',
            id_solicitud: id_solicitud,
            taller_id: taller_id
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
   // APROBAR
    $(document).on('click', '.btn-rechazar', function () {
        let id_solicitud = $(this).data('id');
        let taller_id = $(this).data('taller')


        $.post('index.php', {
            option : 'rechazar',
            id_solicitud: id_solicitud,
            taller_id: taller_id
        }, function (res) {

            if (res.success) {
                alert('Solicitud rechazada');
                location.reload();
            } else {
                alert(res.error);
            }

        }, 'json');
    });

});