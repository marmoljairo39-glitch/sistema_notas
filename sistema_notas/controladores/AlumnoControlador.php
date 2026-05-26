<?php
require_once "modelos/Alumno.php";

class AlumnoControlador {

    public function formulario() {
        require_once "vistas/registrar_alumno.php";
    }

    public function guardar() {
        if ($_SERVER["REQUEST_METHOD"] == "POST") {
            $carnet = $_POST["carnet"];
            $nombre = $_POST["nombre"];
            $apellido = $_POST["apellido"];
            $materia = $_POST["materia"];

            $modelo = new Alumno();
            $modelo->guardar($carnet, $nombre, $apellido, $materia);

            header("Location: index.php?accion=registrarAlumno");
        }
    }
}
?>