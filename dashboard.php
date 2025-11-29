<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Validar sesión
if (!isset($_SESSION['id'])) {
    header('Location: login.php');
    exit;
}

$rol = $_SESSION['rol'] ?? '';
$mod = $_GET['mod'] ?? 'inicio';

// Módulos permitidos por rol (incluye perfil aunque no aparezca en sidebar)
$modulosPermitidos = [
    'administrador' => [
        'inicio','gestionar_usuarios','registrar_inspecciones','inspecciones_realizadas',
        'gestionar_soldadores','evaluacion','producto_no_conforme','indicadores','perfil'
    ],
    'inspector' => [
        'inicio','registrar_inspecciones','inspecciones_realizadas',
        'gestionar_soldadores','evaluacion','producto_no_conforme','indicadores','perfil'
    ]
];

// Validar acceso al módulo
if (!in_array($mod, $modulosPermitidos[$rol])) {
    $mod = 'inicio';
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>SGC</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Bootstrap CSS e Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/dashboard.css">
    <link rel="icon" type="image/png" href="assets/img/logocapri.png">
</head>
<body>

<div class="wrapper">
    <?php include 'includes/sidebar.php'; ?>

    <div class="flex-grow-1 d-flex flex-column">
        <?php include 'includes/header.php'; ?>

        <main class="p-4 flex-grow-1">
            <?php
            // Cargar módulo dinámicamente
            $ruta = "modules/$mod/$mod.php";
            if (file_exists($ruta)) {
                include $ruta;
            } else {
                echo "<div class='alert alert-danger'>Módulo no encontrado.</div>";
            }
            ?>
        </main>

        <?php include 'includes/footer.php'; ?>
    </div>
</div>

<script src="assets/js/dashboard.js"></script>
</body>
</html>
