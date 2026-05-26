<?php
require_once "modelos/Usuario.php";

class LoginControlador {

    public function mostrarLogin() {
        require_once "vistas/login.php";
    }

    public function validarLogin() {
        if ($_SERVER["REQUEST_METHOD"] == "POST") {
            $usuario = $_POST["usuario"];
            $clave = $_POST["clave"];

            $modelo = new Usuario();
            $resultado = $modelo->validar($usuario, $clave);

            if ($resultado->num_rows > 0) {
                session_start();
                $_SESSION["usuario"] = $usuario;
                header("Location: index.php?accion=bienvenida");
            } else {
                echo "Usuario o contraseña incorrectos";
            }
        }
    }

    public function bienvenida() {
        session_start();
        if (!isset($_SESSION["usuario"])) {
            header("Location: index.php");
        }

        require_once "vistas/bienvenida.php";
    }

    public function salir() {
        session_start();
        session_destroy();
        header("Location: index.php");
    }
}
?>