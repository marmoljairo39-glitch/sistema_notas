<?php
require_once __DIR__ . "/../conexion/conexion.php";
class Alumno {
    private $conexion;

    public function __construct() {
        $this->conexion = Conexion::conectar();
    }

    public function guardar($carnet, $nombre, $apellido, $materia) {
        $sql = "INSERT INTO alumnos(carnet, nombre, apellido, materia)
                VALUES('$carnet', '$nombre', '$apellido', '$materia')";
        return $this->conexion->query($sql);
    }

    public function obtenerAlumnos() {
        $sql = "SELECT * FROM alumnos";
        return $this->conexion->query($sql);
    }
}
?>