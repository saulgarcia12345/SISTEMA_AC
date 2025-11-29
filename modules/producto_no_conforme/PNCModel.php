<?php
class PNCModel {
    private $conexion;

    public function __construct($conexion) {
        $this->conexion = $conexion;
    }

    /**
     * Obtener resumen GENERAL de PNC (Con folio + Sin folio) CON FILTROS
     */
    public function obtenerResumenGeneralPNC($fecha_inicio = '', $fecha_fin = '', $filtro_gic = '', $filtro_ib = '', $filtro_inspector = '', $filtro_proceso = '', $filtro_proceso_origen = '') {
        $sql = "SELECT 
                    -- DATOS GENERALES
                    COUNT(DISTINCT i.id) as total_inspecciones,
                    COUNT(CASE WHEN i.cantidad_pnc > 0 THEN 1 END) as inspecciones_con_pnc,
                    COUNT(DISTINCT CONCAT(i.gic, '-', i.ib)) as total_ibs,
                    COUNT(DISTINCT i.gic) as total_gics,
                    COUNT(DISTINCT CASE WHEN i.cantidad_pnc > 0 THEN CONCAT(i.gic, '-', i.ib) ELSE NULL END) as total_ibs_con_pnc,
                    COUNT(DISTINCT CASE WHEN i.cantidad_pnc > 0 THEN i.gic ELSE NULL END) as total_gics_con_pnc,
                    
                    -- CONTEOS DE INSPECCIONES CON/SIN FOLIO
                    -- Una inspección tiene folio si existe en la tabla inspecciones_folios
                    COUNT(DISTINCT CASE WHEN i.cantidad_pnc > 0 AND f.id IS NOT NULL THEN i.id END) as inspecciones_pnc_con_folio,
                    COUNT(CASE WHEN i.cantidad_pnc > 0 AND f.id IS NULL THEN 1 END) as inspecciones_pnc_sin_folio,
                    
                    -- CONTEOS PIEZAS
                    SUM(CASE WHEN i.tipo_inspeccion = 'Piezas' THEN 1 ELSE 0 END) as total_inspecciones_piezas,
                    SUM(CASE WHEN i.tipo_inspeccion = 'Piezas' THEN i.cantidad ELSE 0 END) as total_piezas_inspeccionadas,
                    SUM(CASE WHEN i.tipo_inspeccion = 'Piezas' THEN i.cantidad_pnc ELSE 0 END) as total_pnc_piezas,
                    SUM(CASE WHEN i.tipo_inspeccion = 'Piezas' THEN (i.cantidad - i.cantidad_pnc) ELSE 0 END) as total_aprobadas_piezas,
                    
                    -- PIEZAS CON/SIN FOLIO
                    SUM(CASE WHEN i.tipo_inspeccion = 'Piezas' AND f.id IS NOT NULL THEN i.cantidad_pnc ELSE 0 END) as piezas_pnc_con_folio,
                    SUM(CASE WHEN i.tipo_inspeccion = 'Piezas' AND f.id IS NULL THEN i.cantidad_pnc ELSE 0 END) as piezas_pnc_sin_folio,
                    
                    ROUND((SUM(CASE WHEN i.tipo_inspeccion = 'Piezas' THEN i.cantidad_pnc ELSE 0 END) / 
                        NULLIF(SUM(CASE WHEN i.tipo_inspeccion = 'Piezas' THEN i.cantidad ELSE 0 END), 0)) * 100, 2) as porcentaje_rechazo_piezas,
                    ROUND((SUM(CASE WHEN i.tipo_inspeccion = 'Piezas' THEN (i.cantidad - i.cantidad_pnc) ELSE 0 END) / 
                        NULLIF(SUM(CASE WHEN i.tipo_inspeccion = 'Piezas' THEN i.cantidad ELSE 0 END), 0)) * 100, 2) as porcentaje_eficacia_piezas,
                    
                    -- CONTEOS ENSAMBLES
                    SUM(CASE WHEN i.tipo_inspeccion = 'Ensamble' THEN 1 ELSE 0 END) as total_inspecciones_ensambles,
                    SUM(CASE WHEN i.tipo_inspeccion = 'Ensamble' THEN i.cantidad ELSE 0 END) as total_ensambles_inspeccionados,
                    SUM(CASE WHEN i.tipo_inspeccion = 'Ensamble' THEN i.cantidad_pnc ELSE 0 END) as total_pnc_ensambles,
                    SUM(CASE WHEN i.tipo_inspeccion = 'Ensamble' THEN (i.cantidad - i.cantidad_pnc) ELSE 0 END) as total_aprobadas_ensambles,
                    
                    -- ENSAMBLES CON/SIN FOLIO
                    SUM(CASE WHEN i.tipo_inspeccion = 'Ensamble' AND f.id IS NOT NULL THEN i.cantidad_pnc ELSE 0 END) as ensambles_pnc_con_folio,
                    SUM(CASE WHEN i.tipo_inspeccion = 'Ensamble' AND f.id IS NULL THEN i.cantidad_pnc ELSE 0 END) as ensambles_pnc_sin_folio,
                    
                    ROUND((SUM(CASE WHEN i.tipo_inspeccion = 'Ensamble' THEN i.cantidad_pnc ELSE 0 END) / 
                        NULLIF(SUM(CASE WHEN i.tipo_inspeccion = 'Ensamble' THEN i.cantidad ELSE 0 END), 0)) * 100, 2) as porcentaje_rechazo_ensambles,
                    ROUND((SUM(CASE WHEN i.tipo_inspeccion = 'Ensamble' THEN (i.cantidad - i.cantidad_pnc) ELSE 0 END) / 
                        NULLIF(SUM(CASE WHEN i.tipo_inspeccion = 'Ensamble' THEN i.cantidad ELSE 0 END), 0)) * 100, 2) as porcentaje_eficacia_ensambles,
                    
                    -- PORCENTAJE DE EFICACIA GENERAL
                    ROUND((COUNT(CASE WHEN i.cantidad_pnc = 0 OR i.cantidad_pnc IS NULL THEN 1 END) / 
                        NULLIF(COUNT(DISTINCT i.id), 0)) * 100, 2) as porcentaje_eficacia_general
                    
                FROM inspecciones i
                LEFT JOIN usuarios u ON i.inspector_id = u.id
                LEFT JOIN inspecciones_folios f ON i.id = f.inspeccion_id
                WHERE 1=1";
        
        $params = [];
        $types = '';
        
        if (!empty($filtro_gic)) {
            $sql .= " AND i.gic = ?";
            $params[] = $filtro_gic;
            $types .= 's';
        }
        
        if (!empty($filtro_ib)) {
            $sql .= " AND i.ib = ?";
            $params[] = $filtro_ib;
            $types .= 's';
        }
        
        if (!empty($fecha_inicio)) {
            $sql .= " AND DATE(i.fecha) >= ?";
            $params[] = $fecha_inicio;
            $types .= 's';
        }
        
        if (!empty($fecha_fin)) {
            $sql .= " AND DATE(i.fecha) <= ?";
            $params[] = $fecha_fin;
            $types .= 's';
        }
        
        if (!empty($filtro_inspector)) {
            $sql .= " AND u.alias = ?";
            $params[] = $filtro_inspector;
            $types .= 's';
        }
        
        if (!empty($filtro_proceso)) {
            $sql .= " AND i.proceso = ?";
            $params[] = $filtro_proceso;
            $types .= 's';
        }

        if (!empty($filtro_proceso_origen)) {
            $incluye_produccion = in_array('Produccion', $filtro_proceso_origen);
            
            if ($incluye_produccion) {
                // Si incluye Producción, mostrar folios de Producción + PNC sin folio
                $placeholders = implode(',', array_fill(0, count($filtro_proceso_origen), '?'));
                $sql .= " AND (f.folio_proceso_origen IN ($placeholders) OR f.id IS NULL)";
                foreach ($filtro_proceso_origen as $proceso) {
                    $params[] = $proceso;
                    $types .= 's';
                }
            } else {
                // Si NO incluye Producción, solo mostrar folios de los procesos seleccionados (sin PNC sin folio)
                $placeholders = implode(',', array_fill(0, count($filtro_proceso_origen), '?'));
                $sql .= " AND f.folio_proceso_origen IN ($placeholders) AND f.id IS NOT NULL";
                foreach ($filtro_proceso_origen as $proceso) {
                    $params[] = $proceso;
                    $types .= 's';
                }
            }
        }
        
        if (!empty($params)) {
            $stmt = $this->conexion->prepare($sql);
            $stmt->bind_param($types, ...$params);
            $stmt->execute();
            $result = $stmt->get_result();
        } else {
            $result = $this->conexion->query($sql);
        }
        
        return $result->fetch_assoc();
    }

    /**
     * Obtener todos los folios de PNC con filtros
     */
    /**
     * Obtener todos los folios de PNC con filtros
     */
    public function obtenerFoliosPNC($fecha_inicio = '', $fecha_fin = '', $filtro_gic = '', $filtro_ib = '', $filtro_inspector = '', $filtro_proceso = '', $filtro_proceso_origen = '') {
        $sql = "SELECT 
                    f.id as folio_id,
                    f.inspeccion_id,
                    f.folio_area,
                    f.folio_numero,
                    CONCAT(f.folio_area, '-', f.folio_numero) as folio_completo,
                    f.folio_accion,
                    f.folio_proceso_origen,
                    f.folio_descripcion,
                    DATE_FORMAT(f.fecha_registro, '%Y-%m-%d') as folio_fecha_registro,
                    DATE_FORMAT(f.fecha_registro, '%H:%i:%s') as folio_hora_registro,
                    i.fecha as fecha_inspeccion,
                    i.gic,
                    i.ib,
                    i.proceso,
                    i.subcategoria,
                    i.tipo_inspeccion,
                    i.cantidad,
                    i.cantidad_pnc,
                    u.alias as inspector_nombre
                FROM inspecciones_folios f
                INNER JOIN inspecciones i ON f.inspeccion_id = i.id
                LEFT JOIN usuarios u ON i.inspector_id = u.id
                WHERE 1=1";
        
        $params = [];
        $types = '';
        
        if (!empty($filtro_gic)) {
            $sql .= " AND i.gic = ?";
            $params[] = $filtro_gic;
            $types .= 's';
        }
        
        if (!empty($filtro_ib)) {
            $sql .= " AND i.ib = ?";
            $params[] = $filtro_ib;
            $types .= 's';
        }
        
        if (!empty($fecha_inicio)) {
            $sql .= " AND DATE(i.fecha) >= ?";
            $params[] = $fecha_inicio;
            $types .= 's';
        }
        
        if (!empty($fecha_fin)) {
            $sql .= " AND DATE(i.fecha) <= ?";
            $params[] = $fecha_fin;
            $types .= 's';
        }
        
        if (!empty($filtro_inspector)) {
            $sql .= " AND u.alias = ?";
            $params[] = $filtro_inspector;
            $types .= 's';
        }
        
        if (!empty($filtro_proceso)) {
            $sql .= " AND i.proceso = ?";
            $params[] = $filtro_proceso;
            $types .= 's';
        }
        if (!empty($filtro_proceso_origen)) {
            $placeholders = implode(',', array_fill(0, count($filtro_proceso_origen), '?'));
            $sql .= " AND f.folio_proceso_origen IN ($placeholders)";
            foreach ($filtro_proceso_origen as $proceso) {
                $params[] = $proceso;
                $types .= 's';
            }
        }
        
        $sql .= " ORDER BY f.fecha_registro DESC, f.folio_area, f.folio_numero";
        
        if (!empty($params)) {
            $stmt = $this->conexion->prepare($sql);
            $stmt->bind_param($types, ...$params);
            $stmt->execute();
            return $stmt->get_result();
        } else {
            return $this->conexion->query($sql);
        }
    }

    /**
     * Obtener lista de GICs disponibles
     */
    public function obtenerGICsSinFolio() {
        $sql = "SELECT DISTINCT gic 
                FROM inspecciones 
                WHERE 1=1
                ORDER BY gic";
        
        return $this->conexion->query($sql);
    }

    /**
     * Obtener lista de IBs por GIC
     */
    public function obtenerIBsPorGICSinFolio($gic = '') {
        $sql = "SELECT DISTINCT ib 
                FROM inspecciones 
                WHERE 1=1";
        
        if (!empty($gic)) {
            $sql .= " AND gic = ?";
            $sql .= " ORDER BY ib";
            $stmt = $this->conexion->prepare($sql);
            $stmt->bind_param("s", $gic);
            $stmt->execute();
            return $stmt->get_result();
        } else {
            $sql .= " ORDER BY ib";
            return $this->conexion->query($sql);
        }
    }

    /**
     * Obtener todos los IBs (sin filtro de GIC)
     */
    public function obtenerTodosIBsSinFolio() {
        $sql = "SELECT DISTINCT ib 
                FROM inspecciones 
                ORDER BY ib";
        
        return $this->conexion->query($sql);
    }

    /**
     * Obtener inspectores
     */
    public function obtenerInspectores() {
        $sql = "SELECT DISTINCT u.alias as inspector_nombre
                FROM usuarios u
                INNER JOIN inspecciones i ON u.id = i.inspector_id
                WHERE u.alias IS NOT NULL
                ORDER BY u.alias";
        return $this->conexion->query($sql);
    }

    /**
     * Obtener procesos
     */
    public function obtenerProcesos() {
        $sql = "SELECT DISTINCT i.proceso 
                FROM inspecciones i
                WHERE i.proceso IS NOT NULL AND i.proceso != ''
                ORDER BY i.proceso";
        return $this->conexion->query($sql);
    }

    /**
     * Obtener procesos origen
     */
    public function obtenerProcesosOrigen() {
        $sql = "SELECT DISTINCT f.folio_proceso_origen 
                FROM inspecciones_folios f
                WHERE f.folio_proceso_origen IS NOT NULL AND f.folio_proceso_origen != '' AND f.folio_proceso_origen != 'N/A'
                ORDER BY f.folio_proceso_origen";
        return $this->conexion->query($sql);
    }

}
?>