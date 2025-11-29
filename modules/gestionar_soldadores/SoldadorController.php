<?php
/**
 * CONTROLADOR DE SOLDADORES
 * Maneja todas las peticiones relacionadas con la gestión de soldadores
 */
// Iniciar sesión si no está iniciada
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Validar que el usuario esté autenticado
if (!isset($_SESSION['id'])) {
    header('Location: ../../login.php');
    exit;
}

// Validar que tenga permisos (administrador o inspector)
if (!in_array($_SESSION['rol'], ['administrador', 'inspector'])) {
    header('Location: ../../login.php');
    exit;
}

// Para acciones que modifican datos, solo permitir administrador
$accionesRestringidas = ['crear', 'actualizar', 'eliminar'];
$accion = $_POST['accion'] ?? $_GET['accion'] ?? '';

if (in_array($accion, $accionesRestringidas) && $_SESSION['rol'] !== 'administrador') {
    echo json_encode([
        'exito' => false, 
        'mensaje' => 'No tienes permisos para realizar esta acción'
    ]);
    exit;
}

require_once __DIR__ . '/../../config/database.php';
require_once 'SoldadorModel.php';

$model = new SoldadorModel($conexion);

$accion = $_POST['accion'] ?? $_GET['accion'] ?? '';

switch ($accion) {
    case 'listar':
        $soldadores = $model->listar();
        include 'tabla_soldadores.php';
        break;

    case 'obtener':
        $id = $_POST['id'] ?? $_GET['id'] ?? 0;
        $soldador = $model->obtener($id);
        
        if ($soldador) {
            header('Content-Type: application/json; charset=utf-8');
            echo json_encode($soldador, JSON_UNESCAPED_UNICODE);
        } else {
            echo json_encode(['error' => 'Soldador no encontrado']);
        }
        break;

    case 'listar_activos':
        $soldadores = $model->listarActivos();
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode($soldadores, JSON_UNESCAPED_UNICODE);
        break;

    case 'crear':
        // Recoger datos del formulario
        $data = [
            'ensamble' => trim($_POST['ensamble']),
            'nombre' => trim($_POST['nombre']),
            'apellido' => trim($_POST['apellido']),
            'empresa' => trim($_POST['empresa']),
            'numero_soldador' => trim($_POST['numero_soldador']),
            'tipos_fabricacion' => $_POST['tipos_fabricacion'] ?? [],
            'procesos_soldadura' => isset($_POST['procesos_soldadura']) ? implode(',', $_POST['procesos_soldadura']) : '',
            'certificado' => trim($_POST['certificado']),
            'estatus' => trim($_POST['estatus'])
        ];

        // Validar tipos de fabricación
        if (empty($data['tipos_fabricacion'])) {
            echo json_encode(['exito' => false, 'mensaje' => 'Debe seleccionar al menos un tipo de fabricación']);
            exit;
        }

        // Validar procesos de soldadura
        if (empty($data['procesos_soldadura'])) {
            echo json_encode(['exito' => false, 'mensaje' => 'Debe seleccionar al menos un proceso de soldadura']);
            exit;
        }

        // Agregar subcategorías de fabricación
        foreach ($data['tipos_fabricacion'] as $tipo) {
            $campo = "fabricacion_$tipo";
            $data[$campo] = $_POST[$campo] ?? [];
        }

        $resultado = $model->crear($data);
        echo json_encode($resultado);
        break;

    case 'actualizar':
        $id = $_POST['soldador_id'];
        
        // Recoger datos del formulario
        $data = [
            'ensamble' => trim($_POST['ensamble']),
            'nombre' => trim($_POST['nombre']),
            'apellido' => trim($_POST['apellido']),
            'empresa' => trim($_POST['empresa']),
            'numero_soldador' => trim($_POST['numero_soldador']),
            'tipos_fabricacion' => $_POST['tipos_fabricacion'] ?? [],
            'procesos_soldadura' => isset($_POST['procesos_soldadura']) ? implode(',', $_POST['procesos_soldadura']) : '',
            'certificado' => trim($_POST['certificado']),
            'estatus' => trim($_POST['estatus'])
        ];

        // Validar tipos de fabricación
        if (empty($data['tipos_fabricacion'])) {
            echo json_encode(['exito' => false, 'mensaje' => 'Debe seleccionar al menos un tipo de fabricación']);
            exit;
        }

        // Validar procesos de soldadura
        if (empty($data['procesos_soldadura'])) {
            echo json_encode(['exito' => false, 'mensaje' => 'Debe seleccionar al menos un proceso de soldadura']);
            exit;
        }

        // Agregar subcategorías de fabricación
        foreach ($data['tipos_fabricacion'] as $tipo) {
            $campo = "fabricacion_$tipo";
            $data[$campo] = $_POST[$campo] ?? [];
        }

        $resultado = $model->actualizar($id, $data);
        echo json_encode($resultado);
        break;

    case 'eliminar':
        $id = $_POST['id'] ?? $_GET['id'] ?? 0;
        $resultado = $model->eliminar($id);
        echo json_encode($resultado);
        break;

    default:
        echo json_encode(['exito' => false, 'mensaje' => 'Acción no válida']);
        break;
}