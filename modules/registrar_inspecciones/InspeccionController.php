<?php
/**
 * ================================================================
 * CONTROLADOR: INSPECCIONES
 * ================================================================
 * Descripción: Maneja las peticiones HTTP para inspecciones
 * Rutas: modules/registrar_inspecciones/InspeccionController.php
 * ================================================================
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



// Incluir configuración de base de datos
require_once '../../config/database.php';

// Incluir el modelo
require_once 'InspeccionModel.php';

// Crear instancia del modelo
$inspeccionModel = new InspeccionModel($conexion);

// Configurar encabezados para JSON
header('Content-Type: application/json; charset=utf-8');

// ================================================================
// ROUTER - Detectar acción solicitada
// ================================================================

$accion = $_POST['accion'] ?? $_GET['accion'] ?? '';

try {
    switch ($accion) {
        
        // ============================================================
        // ACCIÓN: CREAR INSPECCIÓN
        // ============================================================
        case 'crear':
            crearInspeccion($inspeccionModel);
            break;
        
        // ============================================================
        // ACCIÓN: OBTENER SOLDADORES ACTIVOS
        // ============================================================
        case 'obtener_soldadores':
            obtenerSoldadores($inspeccionModel);
            break;
        
        // ============================================================
        // ACCIÓN: OBTENER INSPECCIÓN POR ID
        // ============================================================
        case 'obtener':
            obtenerInspeccion($inspeccionModel);
            break;
        
        // ============================================================
        // ACCIÓN: LISTAR TODAS LAS INSPECCIONES
        // ============================================================
        case 'listar':
            listarInspecciones($inspeccionModel);
            break;
        
        // ============================================================
        // ACCIÓN NO VÁLIDA
        // ============================================================
        default:
            echo json_encode([
                'exito' => false,
                'mensaje' => 'Acción no válida',
                'datos' => null
            ]);
            break;
    }
    
} catch (Exception $e) {
    echo json_encode([
        'exito' => false,
        'mensaje' => 'Error en el controlador: ' . $e->getMessage(),
        'datos' => null
    ]);
}

// ================================================================
// FUNCIONES DEL CONTROLADOR
// ================================================================

/**
 * Crea una nueva inspección
 */
function crearInspeccion($modelo) {
    
    // DEBUG: Mostrar datos recibidos
    error_log("=== DATOS RECIBIDOS EN CONTROLADOR ===");
    error_log(print_r($_POST, true));
    error_log("======================================");
    
    // Validar campos obligatorios
    $camposRequeridos = [
        'inspector',
        'proceso',
        'fecha',
        'hora_inicio',
        'hora_fin',
        'gic',
        'ib',
        'subcategoria',
        'tipo_inspeccion',
        'cantidad'
    ];
    
    foreach ($camposRequeridos as $campo) {
        if (!isset($_POST[$campo]) || empty($_POST[$campo])) {
            echo json_encode([
                'exito' => false,
                'mensaje' => "El campo '$campo' es obligatorio",
                'datos' => null
            ]);
            return;
        }
    }
    
    // Preparar datos de inspección
    $datosInspeccion = [
        'inspector' => $_POST['inspector'],
        'proceso' => $_POST['proceso'],
        'subproceso_nivel_1' => $_POST['subproceso_nivel_1'] ?? 'N/A',
        'subproceso_nivel_2' => $_POST['subproceso_nivel_2'] ?? 'N/A',
        'fecha' => $_POST['fecha'],
        'hora_inicio' => $_POST['hora_inicio'],
        'hora_fin' => $_POST['hora_fin'],
        'gic' => $_POST['gic'],
        'ib' => $_POST['ib'],
        'subcategoria' => $_POST['subcategoria'],
        'tipo_fabricacion' => $_POST['tipo_fabricacion'] ?? 0,
        'categoria_fabricacion' => $_POST['categoria_fabricacion'] ?? 'N/A',
        'tipo_inspeccion' => $_POST['tipo_inspeccion'],
        'aplica_muestra_select' => $_POST['aplica_muestra_select'] ?? 'N/A',
        'aplica_prueba_select' => $_POST['aplica_prueba_select'] ?? 'N/A',
        'tipos_prueba' => $_POST['tipos_prueba'] ?? [],
        'validando_plantilla' => $_POST['validando_plantilla'] ?? 'N/A',
        'aplica_especial_select' => $_POST['aplica_especial_select'] ?? 'N/A',
        'tipos_especial' => $_POST['tipos_especial'] ?? [],
        'aplica_soldadura_select' => $_POST['aplica_soldadura_select'] ?? 'N/A',
        'numero_soldador' => $_POST['numero_soldador'] ?? 'N/A',
        'soldadura_cumple_select' => $_POST['soldadura_cumple_select'] ?? 'N/A',
        'discontinuidades' => $_POST['discontinuidades'] ?? [],
        'cantidad' => $_POST['cantidad'],
        'cantidad_liberado' => $_POST['cantidad_liberado'] ?? 0,
        'cantidad_pnc' => $_POST['cantidad_pnc'] ?? 0,
        'cantidad_retrabajo' => $_POST['cantidad_retrabajo'] ?? 0,
        'cantidad_reproceso' => $_POST['cantidad_reproceso'] ?? 0,
        'cantidad_concesion' => $_POST['cantidad_concesion'] ?? 0,
        'aplica_folio_select' => $_POST['aplica_folio_select'] ?? 'N/A',
        'proveedor' => $_POST['proveedor'] ?? 'N/A',
        'orden_compra' => $_POST['orden_compra'] ?? 0,
        'ensamble' => $_POST['ensamble'] ?? 'N/A'
    ];
    
    // Preparar folios (si existen)
    $folios = [];
    
    if (isset($_POST['folio_area']) && is_array($_POST['folio_area'])) {
        $totalFolios = count($_POST['folio_area']);
        
        // DESPUÉS:
        for ($i = 0; $i < $totalFolios; $i++) {
            // Obtener acciones del folio actual
            $accionesKey = 'folio_acciones_' . ($i + 1);
            $acciones = isset($_POST[$accionesKey]) && is_array($_POST[$accionesKey]) 
                ? implode(', ', $_POST[$accionesKey]) 
                : '';
            
            $folios[] = [
                'area' => $_POST['folio_area'][$i] ?? '',
                'numero' => $_POST['folio_numero'][$i] ?? '',
                'accion' => $acciones,
                'proceso_origen' => $_POST['folio_proceso_origen'][$i] ?? 'N/A',
                'descripcion' => $_POST['folio_descripcion'][$i] ?? ''
            ];
        }
    }
    
    // DEBUG: Mostrar datos procesados
    error_log("=== DATOS PROCESADOS ===");
    error_log("Inspección: " . print_r($datosInspeccion, true));
    error_log("Folios: " . print_r($folios, true));
    error_log("========================");
    
    // Crear inspección
    $resultado = $modelo->crearInspeccion($datosInspeccion, $folios);
    
    echo json_encode($resultado, JSON_UNESCAPED_UNICODE);
}

/**
 * Obtiene la lista de soldadores activos
 */
function obtenerSoldadores($modelo) {
    try {
        $soldadores = $modelo->obtenerSoldadoresActivos();
        
        echo json_encode([
            'exito' => true,
            'mensaje' => 'Soldadores obtenidos correctamente',
            'datos' => $soldadores
        ], JSON_UNESCAPED_UNICODE);
        
    } catch (Exception $e) {
        echo json_encode([
            'exito' => false,
            'mensaje' => 'Error al obtener soldadores: ' . $e->getMessage(),
            'datos' => null
        ]);
    }
}

/**
 * Obtiene una inspección específica por ID
 */
function obtenerInspeccion($modelo) {
    $id = $_GET['id'] ?? null;
    
    if (!$id) {
        echo json_encode([
            'exito' => false,
            'mensaje' => 'ID de inspección no proporcionado',
            'datos' => null
        ]);
        return;
    }
    
    try {
        $inspeccion = $modelo->obtenerInspeccionPorId($id);
        
        if (!$inspeccion) {
            echo json_encode([
                'exito' => false,
                'mensaje' => 'Inspección no encontrada',
                'datos' => null
            ]);
            return;
        }
        
        // Obtener folios asociados
        $folios = $modelo->obtenerFoliosPorInspeccion($id);
        $inspeccion['folios'] = $folios;
        
        // Decodificar campos JSON
        if ($inspeccion['tipos_prueba']) {
            $inspeccion['tipos_prueba'] = json_decode($inspeccion['tipos_prueba'], true);
        }
        if ($inspeccion['tipos_especial']) {
            $inspeccion['tipos_especial'] = json_decode($inspeccion['tipos_especial'], true);
        }
        if ($inspeccion['discontinuidades']) {
            $inspeccion['discontinuidades'] = json_decode($inspeccion['discontinuidades'], true);
        }
        
        echo json_encode([
            'exito' => true,
            'mensaje' => 'Inspección obtenida correctamente',
            'datos' => $inspeccion
        ], JSON_UNESCAPED_UNICODE);
        
    } catch (Exception $e) {
        echo json_encode([
            'exito' => false,
            'mensaje' => 'Error al obtener inspección: ' . $e->getMessage(),
            'datos' => null
        ]);
    }
}

/**
 * Lista todas las inspecciones con paginación
 */
function listarInspecciones($modelo) {
    $limite = $_GET['limite'] ?? 100;
    $pagina = $_GET['pagina'] ?? 1;
    $offset = ($pagina - 1) * $limite;
    
    try {
        $inspecciones = $modelo->obtenerTodasInspecciones($limite, $offset);
        
        // Decodificar campos JSON para cada inspección
        foreach ($inspecciones as &$inspeccion) {
            if ($inspeccion['tipos_prueba']) {
                $inspeccion['tipos_prueba'] = json_decode($inspeccion['tipos_prueba'], true);
            }
            if ($inspeccion['tipos_especial']) {
                $inspeccion['tipos_especial'] = json_decode($inspeccion['tipos_especial'], true);
            }
            if ($inspeccion['discontinuidades']) {
                $inspeccion['discontinuidades'] = json_decode($inspeccion['discontinuidades'], true);
            }
        }
        
        echo json_encode([
            'exito' => true,
            'mensaje' => 'Inspecciones obtenidas correctamente',
            'datos' => $inspecciones,
            'paginacion' => [
                'pagina' => $pagina,
                'limite' => $limite,
                'total' => count($inspecciones)
            ]
        ], JSON_UNESCAPED_UNICODE);
        
    } catch (Exception $e) {
        echo json_encode([
            'exito' => false,
            'mensaje' => 'Error al listar inspecciones: ' . $e->getMessage(),
            'datos' => null
        ]);
    }
}

?>