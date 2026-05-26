<!DOCTYPE html>
<html>
<head>
    <title>Ingresar Notas</title>
    <link rel="stylesheet" href="vistas/css/estilos.css">
</head>
<body>

<div class="contenedor">
    <h2>Ingresar Notas</h2>

    <form method="POST" action="index.php?accion=guardarNotas">

        <select name="alumno_id" required>
            <option value="">Seleccione alumno</option>
            <?php while($fila = $alumnos->fetch_assoc()) { ?>
                <option value="<?php echo $fila['id']; ?>">
                    <?php echo $fila['nombre']." ".$fila['apellido']; ?>
                </option>
            <?php } ?>
        </select>

        <input type="number" step="0.01" name="nota1" placeholder="Nota 1 del alunmo" required>
        <input type="number" step="0.01" name="nota2" placeholder="Nota 2 del alunmo" required>
        <input type="number" step="0.01" name="nota3" placeholder="Nota 3 del alunmo" required>
        <input type="number" step="0.01" name="nota4" placeholder="Nota 4 del alunmo" required>

        <button type="submit">Guardar Notas</button>
    </form>

    <br>
    <a href="index.php?accion=bienvenida">Volver</a>
</div>

</body>
</html>