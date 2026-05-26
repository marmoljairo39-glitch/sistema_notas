<?php
require_once "modelos/Alumno.php";
require_once "modelos/Nota.php";

class NotaControlador {

    public function formulario() {
        $modelo = new Alumno();
        $alumnos = $modelo->obtenerAlumnos();

        require_once "vistas/ingresar_notas.php";
    }

    public function guardar() {
        $alumno_id = $_POST["alumno_id"];
        $nota1 = $_POST["nota1"];
        $nota2 = $_POST["nota2"];
        $nota3 = $_POST["nota3"];
        $nota4 = $_POST["nota4"];

        $promedio = ($nota1 + $nota2 + $nota3 + $nota4) / 4;

        $modelo = new Nota();
        $modelo->guardar($alumno_id, $nota1, $nota2, $nota3, $nota4, $promedio);

        header("Location: index.php?accion=reporteNota&id=$alumno_id");
    }

    public function reporte() {
        $alumno_id = $_GET["id"];

        $modelo = new Nota();
        $reporte = $modelo->obtenerReporte($alumno_id);

        require_once "vistas/reporte_notas.php";
    }
}
?>