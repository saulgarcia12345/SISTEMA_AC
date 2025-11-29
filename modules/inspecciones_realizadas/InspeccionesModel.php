<?php
class InspeccionModel {
    private $conexion;

    public function __construct($conexion) {
        $this->conexion = $conexion;
    }

    public function listar($filtros = []) {
        $sql = "SELECT 
                    i.*,
                    u.alias as inspector_nombre,
                    CONCAT(s.nombre, ' ', s.apellido) as soldador_nombre,
                    (SELECT COUNT(*) FROM inspecciones_folios WHERE inspeccion_id = i.id) as total_folios
                FROM inspecciones i
                LEFT JOIN usuarios u ON i.inspector_id = u.id
                LEFT JOIN soldadores s ON i.soldador_id = s.id
                WHERE 1=1";
        
        $params = [];
        $types = "";

        // Filtro por fecha desde
        if (!empty($filtros['fecha_desde'])) {
            $sql .= " AND i.fecha >= ?";
            $params[] = $filtros['fecha_desde'];
            $types .= "s";
        }

        // Filtro por fecha hasta
        if (!empty($filtros['fecha_hasta'])) {
            $sql .= " AND i.fecha <= ?";
            $params[] = $filtros['fecha_hasta'];
            $types .= "s";
        }

        // Filtro por inspector
        if (!empty($filtros['inspector_id']) && $filtros['inspector_id'] !== 'todos') {
            $sql .= " AND i.inspector_id = ?";
            $params[] = $filtros['inspector_id'];
            $types .= "i";
        }

        // Filtro por proceso
        if (!empty($filtros['proceso']) && $filtros['proceso'] !== 'todos') {
            $sql .= " AND i.proceso = ?";
            $params[] = $filtros['proceso'];
            $types .= "s";
        }

        // Filtro por GIC
        if (!empty($filtros['gic'])) {
            $sql .= " AND i.gic LIKE ?";
            $params[] = "%" . $filtros['gic'] . "%";
            $types .= "s";
        }

        // Filtro por IB
        if (!empty($filtros['ib'])) {
            $sql .= " AND i.ib LIKE ?";
            $params[] = "%" . $filtros['ib'] . "%";
            $types .= "s";
        }

        // Filtro por tipo de inspección
        if (!empty($filtros['tipo_inspeccion']) && $filtros['tipo_inspeccion'] !== 'todos') {
            $sql .= " AND i.tipo_inspeccion = ?";
            $params[] = $filtros['tipo_inspeccion'];
            $types .= "s";
        }

        // Filtro por ensamble
        if (!empty($filtros['ensamble']) && $filtros['ensamble'] !== 'todos') {
            $sql .= " AND i.ensamble = ?";
            $params[] = $filtros['ensamble'];
            $types .= "s";
        }

        // Filtro por soldador
        if (!empty($filtros['soldador_id']) && $filtros['soldador_id'] !== 'todos') {
            $sql .= " AND i.soldador_id = ?";
            $params[] = $filtros['soldador_id'];
            $types .= "i";
        }

        // Filtro por subcategoría
        if (!empty($filtros['subcategoria'])) {
            $sql .= " AND i.subcategoria LIKE ?";
            $params[] = "%" . $filtros['subcategoria'] . "%";
            $types .= "s";
        }

        $sql .= " ORDER BY i.fecha DESC, i.hora_inicio DESC";

        if (!empty($params)) {
            $stmt = $this->conexion->prepare($sql);
            $stmt->bind_param($types, ...$params);
            $stmt->execute();
            return $stmt->get_result();
        } else {
            return $this->conexion->query($sql);
        }
    }

    public function obtener($id) {
        $stmt = $this->conexion->prepare("
            SELECT 
                i.*,
                u.alias as inspector_nombre,
                CONCAT(s.nombre, ' ', s.apellido) as soldador_nombre
            FROM inspecciones i
            LEFT JOIN usuarios u ON i.inspector_id = u.id
            LEFT JOIN soldadores s ON i.soldador_id = s.id
            WHERE i.id = ?
        ");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }

    public function obtenerInspectores() {
        $result = $this->conexion->query("SELECT id, alias FROM usuarios ORDER BY alias");
        return $result;
    }

    public function obtenerProcesos() {
        $result = $this->conexion->query("SELECT DISTINCT proceso FROM inspecciones ORDER BY proceso");
        return $result;
    }

    public function obtenerEnsambles() {
        $result = $this->conexion->query("SELECT DISTINCT ensamble FROM inspecciones WHERE ensamble != 'N/A' ORDER BY ensamble");
        return $result;
    }

    public function obtenerSoldadores() {
        $result = $this->conexion->query("SELECT id, CONCAT(nombre, ' ', apellido, ' (', numero_soldador, ')') as nombre_completo FROM soldadores WHERE estatus = 'ACTIVO' ORDER BY nombre");
        return $result;
    }

    public function obtenerFolios($inspeccion_id) {
        $stmt = $this->conexion->prepare("
            SELECT * FROM inspecciones_folios 
            WHERE inspeccion_id = ? 
            ORDER BY fecha_registro DESC
        ");
        $stmt->bind_param("i", $inspeccion_id);
        $stmt->execute();
        return $stmt->get_result();
    }

    public function eliminar($id) {
        // Los folios se eliminan automáticamente por CASCADE
        $stmt = $this->conexion->prepare("DELETE FROM inspecciones WHERE id = ?");
        $stmt->bind_param("i", $id);
        return $stmt->execute();
    }

    public function contarTotales($filtros = []) {
        $sql = "SELECT 
                    COUNT(*) as total_inspecciones,
                    SUM(cantidad) as total_piezas,
                    SUM(cantidad_liberado) as total_liberadas,
                    SUM(cantidad_pnc) as total_pnc
                FROM inspecciones i
                WHERE 1=1";
        
        $params = [];
        $types = "";

        // Aplicar los mismos filtros
        if (!empty($filtros['fecha_desde'])) {
            $sql .= " AND i.fecha >= ?";
            $params[] = $filtros['fecha_desde'];
            $types .= "s";
        }

        if (!empty($filtros['fecha_hasta'])) {
            $sql .= " AND i.fecha <= ?";
            $params[] = $filtros['fecha_hasta'];
            $types .= "s";
        }

        if (!empty($filtros['inspector_id']) && $filtros['inspector_id'] !== 'todos') {
            $sql .= " AND i.inspector_id = ?";
            $params[] = $filtros['inspector_id'];
            $types .= "i";
        }

        if (!empty($filtros['proceso']) && $filtros['proceso'] !== 'todos') {
            $sql .= " AND i.proceso = ?";
            $params[] = $filtros['proceso'];
            $types .= "s";
        }

        if (!empty($params)) {
            $stmt = $this->conexion->prepare($sql);
            $stmt->bind_param($types, ...$params);
            $stmt->execute();
            return $stmt->get_result()->fetch_assoc();
        } else {
            return $this->conexion->query($sql)->fetch_assoc();
        }
    }
}
?>