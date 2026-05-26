<?php
require_once "controladores/LoginControlador.php";
require_once "controladores/AlumnoControlador.php";
require_once "controladores/NotaControlador.php";

$login = new LoginControlador();
$alumno = new AlumnoControlador();

if (isset($_GET["accion"])) {

    switch ($_GET["accion"]) {

        case "validar":
            $login->validarLogin();
            break;

        case "bienvenida":
            $login->bienvenida();
            break;

        case "salir":
            $login->salir();
            break;

        case "registrarAlumno":
            $alumno->formulario();
            break;

        case "guardarAlumno":
            $alumno->guardar();
            break;

        default:
            $login->mostrarLogin();
            break;
    
    case "ingresarNotas":
    $nota = new NotaControlador();
    $nota->formulario();
    break;

    case "guardarNotas":
        $nota = new NotaControlador();
        $nota->guardar();
        break;

    case "reporteNota":
        $nota = new NotaControlador();
        $nota->reporte();
        break;

    }

} else {
    $login->mostrarLogin();
}
?>