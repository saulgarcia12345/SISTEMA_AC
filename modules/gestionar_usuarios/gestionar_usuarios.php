<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
if (!isset($_SESSION['id']) || $_SESSION['rol'] !== 'administrador') {
    header('Location: ../../login.php');
    exit;
}
?>

<link rel="stylesheet" href="modules/gestionar_usuarios/gestionar_usuarios.css">

<div class="container">
    <h2 class="mb-2">👥 Gestionar Usuarios</h2>

    <!-- Formulario -->
    <div class="card mb-4">
        <div class="card-header">➕ Agregar / ✏️ Editar Usuario</div>
        <div class="card-body">
            <form id="formUsuario" class="row g-3">
                <input type="hidden" name="usuario_id" id="usuario_id">
                <div class="col-md-3">
                    <input type="text" name="empresa" id="empresa" class="form-control" placeholder="Empresa" required>
                </div>
                <div class="col-md-3">
                    <input type="text" name="usuario" id="usuario" class="form-control" placeholder="Usuario" required>
                </div>
                <div class="col-md-3">
                    <input type="text" name="alias" id="alias" class="form-control" placeholder="Alias" required>
                </div>
                <div class="col-md-3">
                    <select name="rol" id="rol" class="form-select" required>
                        <option value="">Seleccione Rol</option>
                        <option value="administrador">Administrador</option>
                        <option value="inspector">Inspector</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <input type="password" name="password" id="password" class="form-control" placeholder="Contraseña">
                </div>
                <div class="col-md-3">
                    <input type="password" name="confirmar" id="confirmar" class="form-control" placeholder="Confirmar">
                </div>
                <div class="col-md-3">
                    <button type="submit" class="btn btn-primary w-100">💾 Guardar</button>
                </div>
                <div class="col-md-3">
                    <button type="button" class="btn btn-secondary w-100" id="btnLimpiar">🧹 Limpiar</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Tabla -->
    <div class="card">
        <div class="card-header">📋 Usuarios Registrados</div>
        <div class="card-body p-0">
            <div id="tablaUsuarios"></div>
        </div>
    </div>
</div>

<script src="modules/gestionar_usuarios/gestionar_usuarios.js"></script>
