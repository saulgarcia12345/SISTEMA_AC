<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/../../config/database.php';
require_once 'PerfilModel.php';

// Asegurar sesión activa
if (!isset($_SESSION['id'])) {
    header('Location: ../../login.php');
    exit;
}

$id = $_SESSION['id'];
$rol = $_SESSION['rol'];

$model = new PerfilModel($conexion);

// Si se llama desde el formulario (POST)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $empresa    = $_POST['empresa'] ?? '';
    $usuario    = $_POST['usuario'] ?? '';
    $alias      = $_POST['alias'] ?? '';
    $contrasena = $_POST['contrasena'] ?? '';
    $confirmar  = $_POST['confirmar'] ?? '';

    if ($rol === 'administrador') {
        if (!empty($contrasena)) {
            if ($contrasena !== $confirmar) {
                $_SESSION['error'] = "Las contraseñas no coinciden.";
                header('Location: ../../dashboard.php?mod=perfil');
                exit;
            }
            $passwordHash = password_hash($contrasena, PASSWORD_DEFAULT);
        } else {
            $passwordHash = null;
        }

        $actualizado = $model->actualizarPerfil($id, $empresa, $usuario, $alias, $passwordHash);
        $_SESSION['success'] = $actualizado ? "Perfil actualizado correctamente." : "No se pudieron guardar los cambios.";
    } else {
        $_SESSION['error'] = "No tienes permisos para modificar tu perfil.";
    }

    header('Location: ../../dashboard.php?mod=perfil');
    exit;
}

// Si solo se desea mostrar el perfil
$datos = $model->obtenerPerfilPorId($id);
