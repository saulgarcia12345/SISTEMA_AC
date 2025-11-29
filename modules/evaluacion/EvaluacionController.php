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
require_once 'EvaluacionModel.php';

$model = new EvaluacionModel($conexion);

$accion = $_POST['accion'] ?? $_GET['accion'] ?? '';

// ============================================================================
// SWITCH DE ACCIONES
// ============================================================================

switch ($accion) {
    
    // ========================================================================
    // EVALUACIÓN DE INSPECTORES
    // ========================================================================
    
    /**
     * Obtener lista de inspectores para el filtro
     */
    case 'obtener_lista_inspectores':
        try {
            $resultado = $model->obtenerListaInspectores();
            $inspectores = [];
            
            while ($row = $resultado->fetch_assoc()) {
                $inspectores[] = $row;
            }
            
            echo json_encode($inspectores);
        } catch (Exception $e) {
            echo json_encode([
                'exito' => false, 
                'mensaje' => 'Error al obtener lista de inspectores: ' . $e->getMessage()
            ]);
        }
        break;

    /**
     * Obtener métricas completas de inspectores
     * 
     * Retorna:
     * - inspector_id
     * - inspector_nombre
     * - total_inspecciones
     * - piezas_inspeccionadas
     * - ensambles_inspeccionados
     * - inspecciones_soldadura
     * - ensambles_soldadura
     * - porcentaje_eficacia
     */
    case 'obtener_metricas_inspectores':
        try {
            $filtro_inspector = $_POST['filtro_inspector'] ?? '';
            $fecha_inicio = $_POST['fecha_inicio'] ?? '';
            $fecha_fin = $_POST['fecha_fin'] ?? '';
            
            $resultado = $model->obtenerMetricasInspectores(
                $filtro_inspector, 
                $fecha_inicio, 
                $fecha_fin
            );
            
            $inspectores = [];
            while ($row = $resultado->fetch_assoc()) {
                $inspectores[] = [
                    'inspector_id' => $row['inspector_id'],
                    'inspector_nombre' => $row['inspector_nombre'],
                    'total_inspecciones' => (int)$row['total_inspecciones'],
                    'piezas_inspeccionadas' => (int)$row['piezas_inspeccionadas'],
                    'ensambles_inspeccionados' => (int)$row['ensambles_inspeccionados'],
                    'inspecciones_soldadura' => (int)$row['inspecciones_soldadura'],
                    'ensambles_soldadura' => (int)$row['ensambles_soldadura'],
                    'total_incidencias' => (int)$row['total_incidencias'],
                    'total_inspeccionado' => (int)$row['total_inspeccionado'],
                    'total_liberado' => (int)$row['total_liberado'],
                    'total_pnc' => (int)$row['total_pnc'],
                    'porcentaje_eficacia' => (float)$row['porcentaje_eficacia']
                ];
            }
            
            echo json_encode($inspectores);
            
        } catch (Exception $e) {
            echo json_encode([
                'exito' => false, 
                'mensaje' => 'Error al obtener métricas: ' . $e->getMessage()
            ]);
        }
        break;

    /**
     * Obtener detalle completo de un inspector
     */
    case 'obtener_detalle_inspector':
        try {
            $inspector_id = $_POST['inspector_id'] ?? 0;
            $fecha_inicio = $_POST['fecha_inicio'] ?? '';
            $fecha_fin = $_POST['fecha_fin'] ?? '';
            
            if (empty($inspector_id)) {
                echo json_encode([
                    'exito' => false, 
                    'mensaje' => 'ID de inspector no proporcionado'
                ]);
                break;
            }
            
            $detalle = $model->obtenerDetalleInspector(
                $inspector_id, 
                $fecha_inicio, 
                $fecha_fin
            );
            
            if ($detalle) {
                echo json_encode([
                    'exito' => true,
                    'datos' => $detalle
                ]);
            } else {
                echo json_encode([
                    'exito' => false,
                    'mensaje' => 'No se encontró información del inspector'
                ]);
            }
            
        } catch (Exception $e) {
            echo json_encode([
                'exito' => false, 
                'mensaje' => 'Error al obtener detalle: ' . $e->getMessage()
            ]);
        }
        break;

    /**
     * Obtener inspecciones por tipo de fabricación
     */
    case 'obtener_inspecciones_por_tipo':
        try {
            $inspector_id = $_POST['inspector_id'] ?? 0;
            $fecha_inicio = $_POST['fecha_inicio'] ?? '';
            $fecha_fin = $_POST['fecha_fin'] ?? '';
            
            if (empty($inspector_id)) {
                echo json_encode([]);
                break;
            }
            
            $resultado = $model->obtenerInspeccionesPorTipo(
                $inspector_id, 
                $fecha_inicio, 
                $fecha_fin
            );
            
            $datos = [];
            while ($row = $resultado->fetch_assoc()) {
                $datos[] = $row;
            }
            
            echo json_encode($datos);
            
        } catch (Exception $e) {
            echo json_encode([
                'exito' => false, 
                'mensaje' => 'Error: ' . $e->getMessage()
            ]);
        }
        break;

    /**
     * Obtener historial de inspecciones
     */
    case 'obtener_historial_inspecciones':
        try {
            $inspector_id = $_POST['inspector_id'] ?? 0;
            $fecha_inicio = $_POST['fecha_inicio'] ?? '';
            $fecha_fin = $_POST['fecha_fin'] ?? '';
            $limite = $_POST['limite'] ?? 50;
            
            if (empty($inspector_id)) {
                echo json_encode([]);
                break;
            }
            
            $resultado = $model->obtenerHistorialInspecciones(
                $inspector_id, 
                $fecha_inicio, 
                $fecha_fin,
                $limite
            );
            
            $historial = [];
            while ($row = $resultado->fetch_assoc()) {
                $historial[] = $row;
            }
            
            echo json_encode($historial);
            
        } catch (Exception $e) {
            echo json_encode([
                'exito' => false, 
                'mensaje' => 'Error: ' . $e->getMessage()
            ]);
        }
        break;

    /**
     * Obtener listado de incidencias de un inspector
     */
    case 'obtener_incidencias_inspector':
        try {
            $inspector_id = $_POST['inspector_id'] ?? 0;
            $fecha_inicio = $_POST['fecha_inicio'] ?? '';
            $fecha_fin = $_POST['fecha_fin'] ?? '';
            
            if (empty($inspector_id)) {
                echo json_encode([]);
                break;
            }
            
            $resultado = $model->obtenerIncidenciasInspector(
                $inspector_id, 
                $fecha_inicio, 
                $fecha_fin
            );
            
            $incidencias = [];
            while ($row = $resultado->fetch_assoc()) {
                $incidencias[] = $row;
            }
            
            echo json_encode($incidencias);
            
        } catch (Exception $e) {
            echo json_encode([
                'exito' => false, 
                'mensaje' => 'Error: ' . $e->getMessage()
            ]);
        }
        break;

    /**
     * Marcar o desmarcar una inspección como incidencia
     * Solo para administradores
     */
    case 'marcar_incidencia':
        try {
            // Verificar que el usuario sea administrador
            if ($_SESSION['rol'] !== 'administrador') {
                echo json_encode([
                    'exito' => false, 
                    'mensaje' => 'No tienes permisos para realizar esta acción'
                ]);
                break;
            }
            
            $inspeccion_id = $_POST['inspeccion_id'] ?? 0;
            $es_incidencia = $_POST['es_incidencia'] ?? 0;
            $motivo = $_POST['motivo'] ?? '';
            $usuario_admin_id = $_SESSION['id'];
            
            if (empty($inspeccion_id)) {
                echo json_encode([
                    'exito' => false, 
                    'mensaje' => 'ID de inspección no proporcionado'
                ]);
                break;
            }
            
            $resultado = $model->marcarIncidencia(
                $inspeccion_id, 
                $es_incidencia, 
                $motivo,
                $usuario_admin_id
            );
            
            if ($resultado) {
                echo json_encode([
                    'exito' => true,
                    'mensaje' => $es_incidencia ? 'Incidencia marcada correctamente' : 'Incidencia desmarcada correctamente'
                ]);
            } else {
                echo json_encode([
                    'exito' => false,
                    'mensaje' => 'Error al actualizar la inspección'
                ]);
            }
            
        } catch (Exception $e) {
            echo json_encode([
                'exito' => false, 
                'mensaje' => 'Error: ' . $e->getMessage()
            ]);
        }
        break;

    // ========================================================================
    // EVALUACIÓN DE SOLDADORES (por desarrollar)
    // ========================================================================
    
    case 'obtener_lista_soldadores':
        echo json_encode([]);
        break;

    case 'obtener_metricas_soldadores':
        echo json_encode([]);
        break;

    // ========================================================================
    // ACCIÓN NO VÁLIDA
    // ========================================================================
    
    default:
        echo json_encode([
            'exito' => false, 
            'mensaje' => 'Acción no válida: ' . $accion
        ]);
        break;
}
?>