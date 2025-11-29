<?php
include 'config/database.php';

// Usuarios a insertar
$usuarios = [
    [
        'empresa'    => 'GICSA',
        'usuario'    => 'Alma Garcia Mendez',
        'alias'      => 'AG',
        'contrasena' => 'alma123',
        'rol'        => 'administrador'
    ],
];

$sql = "INSERT INTO usuarios (empresa, usuario, alias, contrasena, rol) VALUES (?, ?, ?, ?, ?)";
$stmt = mysqli_prepare($conexion, $sql);

foreach ($usuarios as $u) {
    // Hashear contraseña con password_hash()
    $hash = password_hash($u['contrasena'], PASSWORD_DEFAULT);

    // Enlazar e insertar
    mysqli_stmt_bind_param($stmt, "sssss", $u['empresa'], $u['usuario'], $u['alias'], $hash, $u['rol']);
    mysqli_stmt_execute($stmt);

    if (mysqli_stmt_affected_rows($stmt) > 0) {
        echo "Usuario " . $u['alias'] . " registrado exitosamente.<br>";
    } else {
        echo "Error al registrar usuario " . $u['alias'] . ": " . mysqli_error($conexion) . "<br>";
    }
}

mysqli_stmt_close($stmt);
mysqli_close($conexion);
?>
