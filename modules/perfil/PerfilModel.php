<?php
class PerfilModel {

    private $conexion;

    public function __construct($conexion) {
        $this->conexion = $conexion;
    }

    // Obtener datos del usuario
    public function obtenerPerfilPorId($id) {
        $sql = "SELECT empresa, usuario, alias, rol FROM usuarios WHERE id = ?";
        $stmt = $this->conexion->prepare($sql);
        $stmt->bind_param("i", $id);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }

    // Actualizar datos del usuario
    public function actualizarPerfil($id, $empresa, $usuario, $alias, $passwordHash = null) {
        if ($passwordHash) {
            $sql = "UPDATE usuarios SET empresa = ?, usuario = ?, alias = ?, contrasena = ? WHERE id = ?";
            $stmt = $this->conexion->prepare($sql);
            $stmt->bind_param("ssssi", $empresa, $usuario, $alias, $passwordHash, $id);
        } else {
            $sql = "UPDATE usuarios SET empresa = ?, usuario = ?, alias = ? WHERE id = ?";
            $stmt = $this->conexion->prepare($sql);
            $stmt->bind_param("sssi", $empresa, $usuario, $alias, $id);
        }
        return $stmt->execute();
    }
}
