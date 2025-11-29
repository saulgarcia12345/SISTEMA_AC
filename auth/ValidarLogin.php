<?php
require_once 'AuthController.php';
require_once __DIR__ . '/../config/database.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $alias = $_POST['alias'] ?? '';
    $contrasena = $_POST['contrasena'] ?? '';

    $auth = new AuthController($conexion);
    $auth->login($alias, $contrasena);
} else {
    header('Location: ../login.php');
    exit;
}
?>
