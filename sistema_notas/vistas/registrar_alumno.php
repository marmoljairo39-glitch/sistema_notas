<!DOCTYPE html>
<html>
<head>
    <title>Registrar Alumno</title>
    <link rel="stylesheet" href="vistas/css/estilos.css">
</head>
<body>

<div class="contenedor">
    <h2>Registrar Alumno</h2>

    <form method="POST" action="index.php?accion=guardarAlumno">
        <input type="text" name="carnet de alumno" placeholder="Carnet del alumno" required>
        <input type="text" name="nombre" placeholder="Nombre" required>
        <input type="text" name="apellido" placeholder="Apellido" required>
        <input type="text" name="materia" placeholder="Materia" required>

        <button type="submit">Guardar Alumno</button>
    </form>

    <br>
    <a href="index.php?accion=bienvenida">Volver</a>
</div>

</body>
</html>