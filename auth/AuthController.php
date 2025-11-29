<?php
require_once 'UsuarioModel.php';

class AuthController {

    private $usuarioModel;

    public function __construct($conexion) {
        $this->usuarioModel = new UsuarioModel($conexion);
        if(session_status() === PHP_SESSION_NONE){
            session_start();
        }
    }

    public function login($alias, $contrasena) {
        $usuario = $this->usuarioModel->obtenerPorAlias($alias);

        if($usuario && password_verify($contrasena, $usuario['contrasena'])) {

            $_SESSION['id']      = $usuario['id'];
            $_SESSION['empresa'] = $usuario['empresa'];
            $_SESSION['usuario'] = $usuario['usuario'];
            $_SESSION['alias']   = $usuario['alias'];
            $_SESSION['rol']     = $usuario['rol'];

            if($usuario['rol'] === 'administrador') {
                header('Location: ../dashboard.php');
            } else {
                header('Location: ../dashboard.php');
            }
            exit;
        }
        $_SESSION['error'] = 'Alias o contraseña incorrectos.';
        header('Location: ../login.php');
        exit;
    }
}
?>
