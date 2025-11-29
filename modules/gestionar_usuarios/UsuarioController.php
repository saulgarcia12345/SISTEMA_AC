<?php
// Evitar cualquier salida antes del JSON
ob_start();

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/../../config/database.php';
require_once 'UsuarioModel.php';

$model = new UsuarioModel($conexion);

$accion = $_POST['accion'] ?? $_GET['accion'] ?? '';

switch ($accion) {
    case 'listar':
        // Limpiar el buffer antes de mostrar HTML
        ob_end_clean();
        $usuarios = $model->listar();
        include 'tabla_usuarios.php';
        break;

    case 'obtener':
        $id = $_POST['id'] ?? 0;
        ob_end_clean();
        header('Content-Type: application/json');
        echo json_encode($model->obtener($id));
        break;

    case 'crear':
        $empresa = trim($_POST['empresa']);
        $usuario = trim($_POST['usuario']);
        $alias = trim($_POST['alias']);
        $rol = $_POST['rol'];
        $password = $_POST['password'];
        $confirmar = $_POST['confirmar'];

        if ($password !== $confirmar) {
            ob_end_clean();
            header('Content-Type: application/json');
            echo json_encode(['exito' => false, 'mensaje' => 'Las contraseñas no coinciden.']);
            exit;
        }

        $hash = password_hash($password, PASSWORD_DEFAULT);
        $exito = $model->crear($empresa, $usuario, $alias, $rol, $hash);

        ob_end_clean();
        header('Content-Type: application/json');
        echo json_encode([
            'exito' => $exito,
            'mensaje' => $exito ? '✅ Usuario agregado correctamente.' : '❌ Error al agregar usuario.'
        ]);
        break;

    case 'actualizar':
        $id = $_POST['usuario_id'];
        $empresa = trim($_POST['empresa']);
        $usuario = trim($_POST['usuario']);
        $alias = trim($_POST['alias']);
        $rol = $_POST['rol'];
        $password = $_POST['password'];
        $confirmar = $_POST['confirmar'];

        if ($password && $password !== $confirmar) {
            ob_end_clean();
            header('Content-Type: application/json');
            echo json_encode(['exito' => false, 'mensaje' => 'Las contraseñas no coinciden.']);
            exit;
        }

        $hash = $password ? password_hash($password, PASSWORD_DEFAULT) : null;
        $exito = $model->actualizar($id, $empresa, $usuario, $alias, $rol, $hash);

        ob_end_clean();
        header('Content-Type: application/json');
        echo json_encode([
            'exito' => $exito,
            'mensaje' => $exito ? '✅ Usuario actualizado correctamente.' : '❌ Error al actualizar usuario.'
        ]);
        break;

    case 'cambiar_estado':
        $id = $_POST['id'] ?? 0;
        $nuevoEstado = $_POST['estado'] ?? 0;
        
        if (!$id || !is_numeric($id)) {
            ob_end_clean();
            header('Content-Type: application/json');
            echo json_encode(['exito' => false, 'mensaje' => '❌ ID de usuario no válido.']);
            exit;
        }
        
        $exito = $model->cambiarEstado($id, $nuevoEstado);
        ob_end_clean();
        header('Content-Type: application/json');
        echo json_encode([
            'exito' => $exito,
            'mensaje' => $exito 
                ? ($nuevoEstado == 1 ? '✅ Usuario activado correctamente.' : '⚠️ Usuario desactivado correctamente.')
                : '❌ Error al cambiar el estado del usuario.'
        ]);
        break;

    case 'eliminar':
        $id = $_POST['id'] ?? 0;
        
        // Validar que el ID sea válido
        if (!$id || !is_numeric($id)) {
            ob_end_clean();
            header('Content-Type: application/json');
            echo json_encode(['exito' => false, 'mensaje' => '❌ ID de usuario no válido.']);
            exit;
        }
        
        try {
            $resultado = $model->eliminar($id);
            ob_end_clean();
            header('Content-Type: application/json');
            echo json_encode($resultado);
        } catch (Exception $e) {
            ob_end_clean();
            header('Content-Type: application/json');
            echo json_encode([
                'exito' => false,
                'mensaje' => '❌ Error al eliminar usuario: ' . $e->getMessage()
            ]);
        }
        break;

    default:
        ob_end_clean();
        header('Content-Type: application/json');
        echo json_encode(['exito' => false, 'mensaje' => 'Acción no válida']);
        break;
}