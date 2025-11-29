<?php session_start(); ?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>SGC</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- CSS del login -->
    <link rel="stylesheet" href="assets/css/login.css">
    <link rel="icon" type="image/png" href="assets/img/logocapri.png">
</head>
<body>

<div class="login-box">
    <div class="logo-container">
        <img src="assets/img/logocapri.png" alt="Logo Empresa">
    </div>
    <h3>Iniciar Sesión</h3>

    <?php if (isset($_SESSION['error'])): ?>
        <div class="alert alert-danger">
            <?= $_SESSION['error']; unset($_SESSION['error']); ?>
        </div>
    <?php endif; ?>

    <form action="auth/ValidarLogin.php" method="POST">
        <div class="mb-3 text-start">
            <label for="alias" class="form-label">Usuario</label>
            <input type="text" name="alias" id="alias" class="form-control" required>
        </div>
        <div class="mb-3 text-start">
            <label for="contrasena" class="form-label">Contraseña</label>
            <input type="password" name="contrasena" id="contrasena" class="form-control" required>
        </div>
        <button type="submit" class="btn btn-custom w-100">Ingresar</button>
        <a href="index.php" class="btn btn-outline-primary btn-outline-custom w-100 mt-2">Volver al inicio</a>
    </form>
</div>

</body>
</html>
