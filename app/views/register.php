<!DOCTYPE html>
<html>

<head>

    <title>Login</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="public/js/jquery-4.0.0.min.js"></script>
    <script src="public/js/register.js"></script>
</head>

<body class="container mt-5 bg-dark text-white">

    <h2 class="text-center">Registro</h2>

    <form id="formRegister">
        <input class="form-control mb-2" name="username" id="username" placeholder="Usuario">

        <input type="password" class="form-control mb-2" name="password" id="password" placeholder="Contraseña">

        <button type="submit" class="mx-auto col-3 btn btn-primary">
            Registrar
        </button>
        <button class="btn btn-secondary col-3 mx-auto">
            <a href="index.php?page=logout" class="nav-link">Volver</a>
        </button>
    </form>




</body>

</html>