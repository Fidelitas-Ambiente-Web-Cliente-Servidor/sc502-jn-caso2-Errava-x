<!DOCTYPE html>
<html>

<head>

    <title>Listado Talleres</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="public/js/jquery-4.0.0.min.js"></script>
</head>

<body class="bg-light">

    <nav class="navbar navbar-expand-lg navbar-dark bg-dark shadow">
        <div class="container-fluid">
            <a class="navbar-brand fw-bold" href="#">Gestion Talleres</a>

            <div class="collapse navbar-collapse justify-content-between">
                <div class="navbar-nav">
                    <a class="nav-link active" href="index.php?page=talleres">Talleres</a>
                    <?php if (isset($_SESSION['rol']) && $_SESSION['rol'] === 'admin'): ?>
                        <a class="nav-link" href="index.php?page=admin">Solicitudes</a>
                    <?php endif; ?>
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
    </nav>
    <main>
        <h2>Talleres</h3>
            <div class="table-container table-responsive">
                <table class="table table-hover align-middle">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Nombre</th>
                            <th>Descripcion</th>
                            <th>Cupo Maximo</th>
                            <th>Cupo Disponible</th>
                            <?php if (isset($_SESSION['rol']) && $_SESSION['rol'] === 'usuario'): ?>
                                <th>Accion</th>
                            <?php endif; ?>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($talleres as $t) { ?>
                            <tr>
                                <td><?= $t['id'] ?></td>
                                <td><?= $t['nombre'] ?></td>
                                <td><?= $t['descripcion'] ?></td>
                                <td><?= $t['cupo_maximo'] ?></td>
                                <td><?= $t['cupo_disponible'] ?></td>
                                <?php if (isset($_SESSION['rol']) && $_SESSION['rol'] === 'usuario'): ?>
                                    <td><button class="btn btn-success btn-solicitar" 
                                    data-id="<?= $t['id']?>" data-session="<?= $_SESSION['id']?>"
                                    data-cupodispo="<?= $t['cupo_disponible'] ?>">
                                    Solicitar</button>
                                </td>
                                <?php endif; ?>
                            </tr>
                        <?php } ?>
                    </tbody>
                </table>
            </div>
    </main>



</body>
<script src="public/js/taller.js"></script>
</html>