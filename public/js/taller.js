

$(document).on('click', '.btn-solicitar', function () {
        let id = $(this).data('id');
        let session = $(this).data('session');
        let cupodispo = $(this).data('cupodispo');

        $.post('index.php', {
            option : 'solicitar',
            id: id,
            session: session
        }, function (res) {

            if (res.success && cupodispo != 0) {
                alert('Solicitud Realizada');
                location.reload();
            } else {
                alert('Solicitud denegada');
                alert(res.error);
            }

        }, 'json');

    });
