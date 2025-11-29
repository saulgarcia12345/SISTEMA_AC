<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Validar que el usuario esté autenticado
if (!isset($_SESSION['id'])) {
    echo json_encode(['exito' => false, 'mensaje' => 'Sesión no válida']);
    exit;
}

require_once __DIR__ . '/../../config/database.php';
require_once 'PNCModel.php';

$model = new PNCModel($conexion);

$accion = $_POST['accion'] ?? $_GET['accion'] ?? '';

switch ($accion) {
    case 'obtener_resumen_general_pnc':
        $fecha_inicio = $_POST['fecha_inicio'] ?? '';
        $fecha_fin = $_POST['fecha_fin'] ?? '';
        $filtro_gic = $_POST['filtro_gic'] ?? '';
        $filtro_ib = $_POST['filtro_ib'] ?? '';
        $filtro_inspector = $_POST['filtro_inspector'] ?? '';
        $filtro_proceso = $_POST['filtro_proceso'] ?? '';
        $filtro_proceso_origen = $_POST['filtro_proceso_origen'] ?? array();
        if (is_string($filtro_proceso_origen)) {
            $filtro_proceso_origen = !empty($filtro_proceso_origen) ? array($filtro_proceso_origen) : array();
        }
        
        
        $resumen = $model->obtenerResumenGeneralPNC($fecha_inicio, $fecha_fin, $filtro_gic, $filtro_ib, $filtro_inspector, $filtro_proceso, $filtro_proceso_origen);

        echo json_encode($resumen);
        break;

    case 'obtener_folios_pnc':
        $fecha_inicio = $_POST['fecha_inicio'] ?? '';
        $fecha_fin = $_POST['fecha_fin'] ?? '';
        $filtro_gic = $_POST['filtro_gic'] ?? '';
        $filtro_ib = $_POST['filtro_ib'] ?? '';
        $filtro_inspector = $_POST['filtro_inspector'] ?? '';
        $filtro_proceso = $_POST['filtro_proceso'] ?? '';
        $filtro_proceso_origen = $_POST['filtro_proceso_origen'] ?? array();
        if (is_string($filtro_proceso_origen)) {
            $filtro_proceso_origen = !empty($filtro_proceso_origen) ? array($filtro_proceso_origen) : array();
        }
        
        $resultado = $model->obtenerFoliosPNC($fecha_inicio, $fecha_fin, $filtro_gic, $filtro_ib, $filtro_inspector, $filtro_proceso, $filtro_proceso_origen);
        
        $folios = [];
        while ($row = $resultado->fetch_assoc()) {
            $folios[] = $row;
        }
        
        echo json_encode($folios);
        break;

    case 'obtener_gics_sin_folio':
        $resultado = $model->obtenerGICsSinFolio();
        
        $gics = [];
        while ($row = $resultado->fetch_assoc()) {
            $gics[] = $row;
        }
        
        echo json_encode($gics);
        break;

    case 'obtener_todos_ibs_sin_folio':
        $resultado = $model->obtenerTodosIBsSinFolio();
        
        $ibs = [];
        while ($row = $resultado->fetch_assoc()) {
            $ibs[] = $row;
        }
        
        echo json_encode($ibs);
        break;

    case 'obtener_ibs_por_gic_sin_folio':
        $gic = $_POST['gic'] ?? '';
        
        if (empty($gic)) {
            $resultado = $model->obtenerTodosIBsSinFolio();
        } else {
            $resultado = $model->obtenerIBsPorGICSinFolio($gic);
        }
        
        $ibs = [];
        while ($row = $resultado->fetch_assoc()) {
            $ibs[] = $row;
        }
        
        echo json_encode($ibs);
        break;

    case 'obtener_inspectores':
        $resultado = $model->obtenerInspectores();
        $inspectores = [];
        while ($row = $resultado->fetch_assoc()) {
            $inspectores[] = $row;
        }
        echo json_encode($inspectores);
        break;

    case 'obtener_procesos':
        $resultado = $model->obtenerProcesos();
        $procesos = [];
        while ($row = $resultado->fetch_assoc()) {
            $procesos[] = $row;
        }
        echo json_encode($procesos);
        break;
    
    case 'obtener_procesos_origen':
        $resultado = $model->obtenerProcesosOrigen();
        $procesos_origen = [];
        while ($row = $resultado->fetch_assoc()) {
            $procesos_origen[] = $row;
        }
        echo json_encode($procesos_origen);
        break;

    default:
        echo json_encode(['exito' => false, 'mensaje' => 'Acción no válida']);
        break;
}
?>