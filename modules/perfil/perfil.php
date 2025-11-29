<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Cargamos el controlador (que carga el modelo y obtiene los datos)
require_once __DIR__ . '/PerfilController.php';

$rol = $_SESSION['rol'];
$readonly = ($rol === 'inspector') ? 'readonly disabled' : '';
?>

<script>
function validarFormulario() {
    const nueva = document.getElementById('contrasena').value;
    const confirmar = document.getElementById('confirmar').value;
    if (nueva && nueva !== confirmar) {
        alert('Las contraseñas no coinciden.');
        return false;
    }
    return true;
}
</script>

<div class="container">
    <h3 class="mb-4">Editar Perfil</h3>

    <form method="POST" action="/SISTEMA_AC/modules/perfil/PerfilController.php" onsubmit="return validarFormulario();">

        <div class="mb-3">
            <label for="empresa" class="form-label">Empresa</label>
            <input type="text" name="empresa" id="empresa" class="form-control"
                   value="<?= htmlspecialchars($datos['empresa']) ?>" <?= $readonly ?> required>
        </div>

        <div class="mb-3">
            <label for="usuario" class="form-label">Usuario</label>
            <input type="text" name="usuario" id="usuario" class="form-control"
                   value="<?= htmlspecialchars($datos['usuario']) ?>" <?= $readonly ?> required>
        </div>

        <div class="mb-3">
            <label for="alias" class="form-label">Alias</label>
            <input type="text" name="alias" id="alias" class="form-control"
                   value="<?= htmlspecialchars($datos['alias']) ?>" <?= $readonly ?> required>
        </div>

        <div class="mb-3">
            <label for="rol" class="form-label">Rol</label>
            <input type="text" id="rol" class="form-control"
                   value="<?= htmlspecialchars(ucfirst($datos['rol'])) ?>" disabled>
        </div>

        <div class="mb-3">
            <label for="contrasena" class="form-label">Nueva Contraseña (opcional)</label>
            <input type="password" name="contrasena" id="contrasena" class="form-control"
                   placeholder="********" <?= $readonly ?>>
        </div>

        <div class="mb-3">
            <label for="confirmar" class="form-label">Confirmar Contraseña</label>
            <input type="password" name="confirmar" id="confirmar" class="form-control"
                   placeholder="********" <?= $readonly ?>>
        </div>

        <?php if ($rol === 'administrador'): ?>
            <button type="submit" class="btn btn-primary">Guardar Cambios</button>
        <?php endif; ?>
    </form>

    <?php if ($rol === 'inspector'): ?>
        <p class="text-muted mt-2">Como inspector, no puedes modificar tus datos.</p>
    <?php endif; ?>
</div>
