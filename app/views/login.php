<!DOCTYPE html>
<html>

<head>

    <title>Login</title>

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css"
        rel="stylesheet">
    <script src="public/js/jquery-4.0.0.min.js"></script>
    <script src="public/js/auth.js"></script>
</head>

<body class="container bg-dark text-white ">

    <h2 class="text-center mt-5">Login</h2>

    <form id="formLogin" class="align-middle">
        <input
            class="form-control mb-2"
            name="username"
            id="username"
            placeholder="Usuario">

        <input
            type="password"
            class="form-control mb-2"
            name="password"
            id="password"
            placeholder="Contraseña">

        <button type="submit" class="btn btn-primary col-3  mx-auto">
            Ingresar
        </button>
        <a href="index.php?page=registro" class="btn btn-secondary col-3 mx-auto">Registrarse</a>
    </form>



</body>

</html>