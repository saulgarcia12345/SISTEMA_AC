<?php
class EvaluacionModel {
    private $conexion;

    public function __construct($conexion) {
        $this->conexion = $conexion;
    }

    // ========================================================================
    // EVALUACIÓN DE INSPECTORES
    // ========================================================================

    /**
     * Obtener lista de inspectores para filtro
     */
    public function obtenerListaInspectores() {
        $sql = "SELECT DISTINCT 
                    u.id as inspector_id,
                    u.alias as inspector_nombre
                FROM usuarios u
                INNER JOIN inspecciones i ON u.id = i.inspector_id
                WHERE u.rol = 'inspector'
                ORDER BY u.alias ASC";
        
        return $this->conexion->query($sql);
    }

    /**
     * Obtener métricas completas de inspectores
     * 
     * Calcula:
     * - Total de inspecciones realizadas
     * - Cantidad de piezas inspeccionadas
     * - Cantidad de ensambles inspeccionados
     * - Cantidad de inspecciones que involucran soldadura
     * - Cantidad de ensambles que involucran soldadura
     * - Cantidad de incidencias (inspecciones marcadas como erróneas por el administrador)
     * - Porcentaje de eficacia (liberado vs total)
     */
    public function obtenerMetricasInspectores($filtro_inspector = '', $fecha_inicio = '', $fecha_fin = '') {
        $sql = "SELECT 
                    u.id as inspector_id,
                    u.alias as inspector_nombre,
                    
                    -- Total de inspecciones
                    COUNT(i.id) as total_inspecciones,
                    
                    -- Cantidad de piezas inspeccionadas (suma de cantidad cuando tipo_inspeccion = 'Piezas')
                    SUM(CASE 
                        WHEN i.tipo_inspeccion = 'Piezas' THEN i.cantidad 
                        ELSE 0 
                    END) as piezas_inspeccionadas,
                    
                    -- Cantidad de ensambles inspeccionados (suma de cantidad cuando tipo_inspeccion = 'Ensamble')
                    SUM(CASE 
                        WHEN i.tipo_inspeccion = 'Ensamble' THEN i.cantidad 
                        ELSE 0 
                    END) as ensambles_inspeccionados,
                    
                    -- Cantidad de inspecciones que involucran soldadura
                    COUNT(CASE 
                        WHEN i.aplica_soldadura_select = 'si' THEN 1 
                        ELSE NULL 
                    END) as inspecciones_soldadura,
                    
                    -- Cantidad de ensambles que involucran soldadura
                    SUM(CASE 
                        WHEN i.aplica_soldadura_select = 'si' AND i.tipo_inspeccion = 'Ensamble' THEN i.cantidad 
                        ELSE 0 
                    END) as ensambles_soldadura,
                    
                    -- Cantidad de incidencias (inspecciones marcadas como incidencia por el administrador)
                    COUNT(CASE 
                        WHEN i.es_incidencia = 1 THEN 1 
                        ELSE NULL 
                    END) as total_incidencias,
                    
                    -- Métricas de calidad
                    SUM(i.cantidad) as total_inspeccionado,
                    SUM(i.cantidad_liberado) as total_liberado,
                    SUM(i.cantidad_pnc) as total_pnc,
                    
                    -- Porcentaje de eficacia
                    ROUND(
                        (SUM(i.cantidad_liberado) / NULLIF(SUM(i.cantidad), 0)) * 100, 
                        2
                    ) as porcentaje_eficacia
                    
                FROM usuarios u
                INNER JOIN inspecciones i ON u.id = i.inspector_id
                WHERE u.rol = 'inspector'";
        
        $params = [];
        $types = '';
        
        // Aplicar filtro de inspector específico
        if (!empty($filtro_inspector)) {
            $sql .= " AND u.id = ?";
            $params[] = $filtro_inspector;
            $types .= 'i';
        }
        
        // Aplicar filtro de fecha inicio
        if (!empty($fecha_inicio)) {
            $sql .= " AND i.fecha >= ?";
            $params[] = $fecha_inicio;
            $types .= 's';
        }
        
        // Aplicar filtro de fecha fin
        if (!empty($fecha_fin)) {
            $sql .= " AND i.fecha <= ?";
            $params[] = $fecha_fin;
            $types .= 's';
        }
        
        $sql .= " GROUP BY u.id, u.alias
                  ORDER BY total_inspecciones DESC";
        
        // Ejecutar query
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
     * Obtener detalle completo de un inspector específico
     */
    public function obtenerDetalleInspector($inspector_id, $fecha_inicio = '', $fecha_fin = '') {
        $sql = "SELECT 
                    u.id as inspector_id,
                    u.alias as inspector_nombre,
                    u.empresa,
                    u.email,
                    
                    -- Total de inspecciones
                    COUNT(i.id) as total_inspecciones,
                    
                    -- Piezas y ensambles
                    SUM(CASE WHEN i.tipo_inspeccion = 'Piezas' THEN i.cantidad ELSE 0 END) as piezas_inspeccionadas,
                    SUM(CASE WHEN i.tipo_inspeccion = 'Ensamble' THEN i.cantidad ELSE 0 END) as ensambles_inspeccionados,
                    
                    -- Soldadura
                    COUNT(CASE WHEN i.aplica_soldadura_select = 'si' THEN 1 ELSE NULL END) as inspecciones_soldadura,
                    SUM(CASE WHEN i.aplica_soldadura_select = 'si' AND i.tipo_inspeccion = 'Ensamble' THEN i.cantidad ELSE 0 END) as ensambles_soldadura,
                    
                    -- Incidencias
                    COUNT(CASE WHEN i.es_incidencia = 1 THEN 1 ELSE NULL END) as total_incidencias,
                    
                    -- Métricas generales
                    SUM(i.cantidad) as total_inspeccionado,
                    SUM(i.cantidad_liberado) as total_liberado,
                    SUM(i.cantidad_pnc) as total_pnc,
                    SUM(i.cantidad_retrabajo) as total_retrabajo,
                    SUM(i.cantidad_reproceso) as total_reproceso,
                    SUM(i.cantidad_concesion) as total_concesion,
                    
                    -- Porcentajes
                    ROUND((SUM(i.cantidad_liberado) / NULLIF(SUM(i.cantidad), 0)) * 100, 2) as porcentaje_eficacia,
                    ROUND((SUM(i.cantidad_pnc) / NULLIF(SUM(i.cantidad), 0)) * 100, 2) as porcentaje_pnc
                    
                FROM usuarios u
                INNER JOIN inspecciones i ON u.id = i.inspector_id
                WHERE u.id = ?";
        
        $params = [$inspector_id];
        $types = 'i';
        
        if (!empty($fecha_inicio)) {
            $sql .= " AND i.fecha >= ?";
            $params[] = $fecha_inicio;
            $types .= 's';
        }
        
        if (!empty($fecha_fin)) {
            $sql .= " AND i.fecha <= ?";
            $params[] = $fecha_fin;
            $types .= 's';
        }
        
        $sql .= " GROUP BY u.id, u.alias, u.empresa, u.email";
        
        $stmt = $this->conexion->prepare($sql);
        $stmt->bind_param($types, ...$params);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }

    /**
     * Obtener inspecciones por tipo de fabricación de un inspector
     */
    public function obtenerInspeccionesPorTipo($inspector_id, $fecha_inicio = '', $fecha_fin = '') {
        $sql = "SELECT 
                    CASE 
                        WHEN i.tipo_fabricacion = 1 THEN 'Tipo 1'
                        WHEN i.tipo_fabricacion = 2 THEN 'Tipo 2'
                        WHEN i.tipo_fabricacion = 3 THEN 'Tipo 3'
                        WHEN i.tipo_fabricacion = 4 THEN 'Tipo 4'
                        ELSE 'Sin Tipo'
                    END as tipo_fabricacion,
                    COUNT(i.id) as cantidad_inspecciones,
                    SUM(i.cantidad) as total_piezas
                FROM inspecciones i
                WHERE i.inspector_id = ?";
        
        $params = [$inspector_id];
        $types = 'i';
        
        if (!empty($fecha_inicio)) {
            $sql .= " AND i.fecha >= ?";
            $params[] = $fecha_inicio;
            $types .= 's';
        }
        
        if (!empty($fecha_fin)) {
            $sql .= " AND i.fecha <= ?";
            $params[] = $fecha_fin;
            $types .= 's';
        }
        
        $sql .= " GROUP BY i.tipo_fabricacion
                  ORDER BY i.tipo_fabricacion";
        
        $stmt = $this->conexion->prepare($sql);
        $stmt->bind_param($types, ...$params);
        $stmt->execute();
        return $stmt->get_result();
    }

    /**
     * Obtener historial de inspecciones de un inspector
     */
    public function obtenerHistorialInspecciones($inspector_id, $fecha_inicio = '', $fecha_fin = '', $limite = 50) {
        $sql = "SELECT 
                    i.id,
                    i.fecha,
                    i.tipo_inspeccion,
                    i.tipo_fabricacion,
                    i.cantidad,
                    i.cantidad_liberado,
                    i.cantidad_pnc,
                    i.aplica_soldadura_select,
                    i.es_incidencia,
                    i.notas,
                    i.motivo_incidencia,
                    i.fecha_marcado_incidencia
                FROM inspecciones i
                WHERE i.inspector_id = ?";
        
        $params = [$inspector_id];
        $types = 'i';
        
        if (!empty($fecha_inicio)) {
            $sql .= " AND i.fecha >= ?";
            $params[] = $fecha_inicio;
            $types .= 's';
        }
        
        if (!empty($fecha_fin)) {
            $sql .= " AND i.fecha <= ?";
            $params[] = $fecha_fin;
            $types .= 's';
        }
        
        $sql .= " ORDER BY i.fecha DESC LIMIT ?";
        $params[] = $limite;
        $types .= 'i';
        
        $stmt = $this->conexion->prepare($sql);
        $stmt->bind_param($types, ...$params);
        $stmt->execute();
        return $stmt->get_result();
    }

    /**
     * Obtener listado de incidencias de un inspector
     */
    public function obtenerIncidenciasInspector($inspector_id, $fecha_inicio = '', $fecha_fin = '') {
        $sql = "SELECT 
                    i.id as inspeccion_id,
                    i.fecha,
                    i.tipo_inspeccion,
                    i.tipo_fabricacion,
                    i.cantidad,
                    i.motivo_incidencia,
                    i.fecha_marcado_incidencia,
                    u_admin.alias as marcado_por
                FROM inspecciones i
                LEFT JOIN usuarios u_admin ON i.usuario_marca_incidencia = u_admin.id
                WHERE i.inspector_id = ?
                AND i.es_incidencia = 1";
        
        $params = [$inspector_id];
        $types = 'i';
        
        if (!empty($fecha_inicio)) {
            $sql .= " AND i.fecha >= ?";
            $params[] = $fecha_inicio;
            $types .= 's';
        }
        
        if (!empty($fecha_fin)) {
            $sql .= " AND i.fecha <= ?";
            $params[] = $fecha_fin;
            $types .= 's';
        }
        
        $sql .= " ORDER BY i.fecha_marcado_incidencia DESC";
        
        $stmt = $this->conexion->prepare($sql);
        $stmt->bind_param($types, ...$params);
        $stmt->execute();
        return $stmt->get_result();
    }

    /**
     * Marcar o desmarcar una inspección como incidencia
     */
    public function marcarIncidencia($inspeccion_id, $es_incidencia, $motivo = '', $usuario_admin_id = null) {
        if ($es_incidencia) {
            // Marcar como incidencia
            $sql = "UPDATE inspecciones 
                    SET es_incidencia = 1, 
                        motivo_incidencia = ?, 
                        usuario_marca_incidencia = ?,
                        fecha_marcado_incidencia = NOW()
                    WHERE id = ?";
            
            $stmt = $this->conexion->prepare($sql);
            $stmt->bind_param("sii", $motivo, $usuario_admin_id, $inspeccion_id);
        } else {
            // Desmarcar incidencia
            $sql = "UPDATE inspecciones 
                    SET es_incidencia = 0, 
                        motivo_incidencia = NULL, 
                        usuario_marca_incidencia = NULL,
                        fecha_marcado_incidencia = NULL
                    WHERE id = ?";
            
            $stmt = $this->conexion->prepare($sql);
            $stmt->bind_param("i", $inspeccion_id);
        }
        
        return $stmt->execute();
    }

    // ========================================================================
    // EVALUACIÓN DE SOLDADORES (por desarrollar)
    // ========================================================================
    
    public function obtenerListaSoldadores() {
        // TODO: Implementar
        return $this->conexion->query("SELECT 1 LIMIT 0");
    }

    public function obtenerMetricasSoldadores($filtro_soldador = '', $filtro_ensamble = '', $fecha_inicio = '', $fecha_fin = '') {
        // TODO: Implementar
        return $this->conexion->query("SELECT 1 LIMIT 0");
    }
}
?>