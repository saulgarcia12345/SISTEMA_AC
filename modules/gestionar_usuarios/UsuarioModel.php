<?php
class UsuarioModel {
    private $conexion;

    public function __construct($conexion) {
        $this->conexion = $conexion;
    }

    public function listar() {
        // Mostrar todos los usuarios (activos e inactivos)
        $result = $this->conexion->query("SELECT * FROM usuarios ORDER BY activo DESC, creado_en DESC");
        return $result;
    }

    public function obtener($id) {
        $stmt = $this->conexion->prepare("SELECT id, empresa, usuario, alias, rol, activo FROM usuarios WHERE id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }

    public function crear($empresa, $usuario, $alias, $rol, $hash) {
        $stmt = $this->conexion->prepare("INSERT INTO usuarios (empresa, usuario, alias, rol, contrasena, activo) VALUES (?, ?, ?, ?, ?, 1)");
        $stmt->bind_param("sssss", $empresa, $usuario, $alias, $rol, $hash);
        return $stmt->execute();
    }

    public function actualizar($id, $empresa, $usuario, $alias, $rol, $hash = null) {
        if ($hash) {
            $stmt = $this->conexion->prepare("UPDATE usuarios SET empresa=?, usuario=?, alias=?, rol=?, contrasena=? WHERE id=?");
            $stmt->bind_param("sssssi", $empresa, $usuario, $alias, $rol, $hash, $id);
        } else {
            $stmt = $this->conexion->prepare("UPDATE usuarios SET empresa=?, usuario=?, alias=?, rol=? WHERE id=?");
            $stmt->bind_param("ssssi", $empresa, $usuario, $alias, $rol, $id);
        }
        return $stmt->execute();
    }

    public function cambiarEstado($id, $nuevoEstado) {
        $stmt = $this->conexion->prepare("UPDATE usuarios SET activo = ? WHERE id = ?");
        $stmt->bind_param("ii", $nuevoEstado, $id);
        return $stmt->execute();
    }

    public function eliminar($id) {
        try {
            // Verificar si el usuario tiene inspecciones asociadas
            $stmt = $this->conexion->prepare("SELECT COUNT(*) as total FROM inspecciones WHERE inspector_id = ?");
            $stmt->bind_param("i", $id);
            $stmt->execute();
            $result = $stmt->get_result()->fetch_assoc();
            
            if ($result['total'] > 0) {
                // Si tiene inspecciones, NO permitir eliminación
                return [
                    'exito' => false,
                    'mensaje' => '⚠️ No se puede eliminar. El usuario tiene ' . $result['total'] . ' inspección(es) asociada(s). Puedes desactivarlo en su lugar.'
                ];
            }
            
            // Si no tiene inspecciones, eliminar permanentemente
            $stmt = $this->conexion->prepare("DELETE FROM usuarios WHERE id = ?");
            $stmt->bind_param("i", $id);
            
            if ($stmt->execute()) {
                return [
                    'exito' => true,
                    'mensaje' => '🗑️ Usuario eliminado correctamente.'
                ];
            } else {
                return [
                    'exito' => false,
                    'mensaje' => '❌ Error al eliminar el usuario.'
                ];
            }
            
        } catch (mysqli_sql_exception $e) {
            if (strpos($e->getMessage(), 'foreign key constraint') !== false) {
                return [
                    'exito' => false,
                    'mensaje' => '⚠️ No se puede eliminar. El usuario tiene registros asociados. Desactívalo en su lugar.'
                ];
            }
            
            return [
                'exito' => false,
                'mensaje' => '❌ Error: ' . $e->getMessage()
            ];
        }
    }
}