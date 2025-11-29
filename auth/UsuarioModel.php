<?php
require_once __DIR__ . '/../config/database.php';

class UsuarioModel {

    private $conexion;

    public function __construct($conexion) {
        $this->conexion = $conexion;
    }

    public function obtenerPorAlias($alias) {
        $sql = "SELECT id, empresa, usuario, alias, contrasena, rol 
                FROM usuarios 
                WHERE alias = ? 
                LIMIT 1";

        $stmt = $this->conexion->prepare($sql);
        $stmt->bind_param("s", $alias);
        $stmt->execute();
        $resultado = $stmt->get_result();

        if($resultado && $resultado->num_rows === 1) {
            return $resultado->fetch_assoc();
        }

        return null;
    }
}
?>
