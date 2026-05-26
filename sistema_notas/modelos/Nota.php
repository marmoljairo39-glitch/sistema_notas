<?php
require_once __DIR__ . "/../conexion/conexion.php";
class Nota {
    private $conexion;

    public function __construct() {
        $this->conexion = Conexion::conectar();
    }

    public function guardar($alumno_id, $nota1, $nota2, $nota3, $nota4, $promedio) {
        $sql = "INSERT INTO notas(alumno_id, nota1, nota2, nota3, nota4, promedio)
                VALUES('$alumno_id', '$nota1', '$nota2', '$nota3', '$nota4', '$promedio')";
        return $this->conexion->query($sql);
    }

    public function obtenerReporte($alumno_id) {
        $sql = "SELECT a.carnet, a.nombre, a.apellido, a.materia,
                       n.nota1, n.nota2, n.nota3, n.nota4, n.promedio
                FROM alumnos a
                INNER JOIN notas n ON a.id = n.alumno_id
                WHERE a.id = '$alumno_id'";

        return $this->conexion->query($sql);
    }
}
?>