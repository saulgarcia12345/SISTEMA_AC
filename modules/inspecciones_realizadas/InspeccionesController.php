<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/../../config/database.php';
require_once 'InspeccionesModel.php';

$model = new InspeccionModel($conexion);

$accion = $_POST['accion'] ?? $_GET['accion'] ?? '';

switch ($accion) {
    case 'listar':
        $filtros = [
            'fecha_desde' => $_POST['fecha_desde'] ?? '',
            'fecha_hasta' => $_POST['fecha_hasta'] ?? '',
            'inspector_id' => $_POST['inspector_id'] ?? '',
            'proceso' => $_POST['proceso'] ?? '',
            'gic' => $_POST['gic'] ?? '',
            'ib' => $_POST['ib'] ?? '',
            'tipo_inspeccion' => $_POST['tipo_inspeccion'] ?? '',
            'ensamble' => $_POST['ensamble'] ?? '',
            'soldador_id' => $_POST['soldador_id'] ?? '',
            'subcategoria' => $_POST['subcategoria'] ?? ''
        ];
        
        $inspecciones = $model->listar($filtros);
        $totales = $model->contarTotales($filtros);
        include 'tabla_inspecciones.php';
        break;

    case 'obtener':
        $id = $_POST['id'] ?? 0;
        $inspeccion = $model->obtener($id);
        
        // Obtener folios asociados
        $folios = $model->obtenerFolios($id);
        $folios_array = [];
        while ($folio = $folios->fetch_assoc()) {
            $folios_array[] = $folio;
        }
        
        $inspeccion['folios'] = $folios_array;
        echo json_encode($inspeccion);
        break;

    case 'eliminar':
        $id = $_POST['id'] ?? 0;
        $exito = $model->eliminar($id);
        echo json_encode([
            'exito' => $exito,
            'mensaje' => $exito ? '🗑️ Inspección eliminada correctamente.' : '❌ Error al eliminar inspección.'
        ]);
        break;

    case 'obtener_filtros':
        $inspectores = $model->obtenerInspectores();
        $procesos = $model->obtenerProcesos();
        $ensambles = $model->obtenerEnsambles();
        $soldadores = $model->obtenerSoldadores();
        
        $data = [
            'inspectores' => [],
            'procesos' => [],
            'ensambles' => [],
            'soldadores' => []
        ];
        
        while ($row = $inspectores->fetch_assoc()) {
            $data['inspectores'][] = $row;
        }
        
        while ($row = $procesos->fetch_assoc()) {
            $data['procesos'][] = $row;
        }
        
        while ($row = $ensambles->fetch_assoc()) {
            $data['ensambles'][] = $row;
        }
        
        while ($row = $soldadores->fetch_assoc()) {
            $data['soldadores'][] = $row;
        }
        
        echo json_encode($data);
        break;

    default:
        echo json_encode(['exito' => false, 'mensaje' => 'Acción no válida']);
        break;
}