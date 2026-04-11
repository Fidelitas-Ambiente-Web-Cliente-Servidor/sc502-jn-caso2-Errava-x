<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - Solicitudes pendientes</title>
    <link rel="stylesheet" href="/public/css/style.css">
    <script src="public/js/jquery-4.0.0.min.js"></script>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body class="bg-light">
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark shadow">
        <div class="container-fluid">
            <a class="navbar-brand fw-bold" href="#">Panel Admin</a>

            <div class="collapse navbar-collapse justify-content-between">
                <div class="navbar-nav">
                    <a class="nav-link" href="index.php?page=talleres">Talleres</a>
                    <a class="nav-link active" href="index.php?page=admin">Solicitudes</a>
                </div>

                <div class="d-flex align-items-center gap-3">
                    <span class="text-white">
                        Admin: <?= htmlspecialchars($_SESSION['nombre'] ?? $_SESSION['user'] ?? 'Administrador') ?>
                    </span>
                    <button id="btnLogout" class="btn btn-outline-light btn-sm">
                        <a href="index.php?page=logout" class="nav-link">Cerrar Sesión</a>
                    </button>
                </div>
            </div>
        </div>
    </nav>

    <main>
        <h2>Solicitudes pendientes de aprobación</h2>
        <p>Si no carga probablemente no ha creado el SP que puse en el modelo</p>

        <div class="table-container table-responsive">
            <table class="table table-hover align-middle" id="tabla-solicitudes">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Taller</th>
                        <th>Taller ID</th>
                        <th>Solicitante</th>
                        <th>Fecha</th>
                        <th>Estado</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody id="solicitudes-body">
                    <?php foreach ($solicitudes as $s) { ?>
                        <tr>
                            <td class="id_solicitud"><?= $s['id_solicitud'] ?></td>
                            <td class="nombre_taller"><?= $s['nombre_taller'] ?></td>
                            <td class="taller_id"><?= $s['taller_id'] ?></td>
                            <td class="nombre_usuario"><?= $s['nombre_usuario'] ?></td>
                            <td class="fecha_solicitud"><?= $s['fecha_solicitud'] ?></td>
                            <td class="estado"><?= $s['estado'] ?></td>
                            <td>
                                <button class="btn btn-success col-3 mx-auto btn-aprobar" data-id="<?= $s['id_solicitud']?>" data-taller="<?= $s['taller_id']?>">
                                    Aprobar
                                </button>
                                <button class="btn btn-danger col-3 mx-auto btn-rechazar" data-id="<?= $s['id_solicitud']?>" data-taller="<?= $s['taller_id']?>">
                                    Rechazar
                                </button>
                            </td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>


        </div>
    </main>

    <div id="mensaje"></div>


</body>
<script src="public/js/solicitud.js"></script>

</html>
