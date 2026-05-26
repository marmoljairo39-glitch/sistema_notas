<!DOCTYPE html>
<html>
<head>
    <title>Reporte de Notas</title>
    <link rel="stylesheet" href="vistas/css/estilos.css">
</head>
<body>

<div class="contenedor">
    <h2>Reporte de Notas</h2>

    <?php $fila = $reporte->fetch_assoc(); ?>

    <p><strong>Carnet:</strong> <?php echo $fila["carnet"]; ?></p>
    <p><strong>Alumno:</strong> <?php echo $fila["nombre"]." ".$fila["apellido"]; ?></p>
    <p><strong>Materia:</strong> <?php echo $fila["materia"]; ?></p>

    <p><strong>Nota 1:</strong> <?php echo $fila["nota1"]; ?></p>
    <p><strong>Nota 2:</strong> <?php echo $fila["nota2"]; ?></p>
    <p><strong>Nota 3:</strong> <?php echo $fila["nota3"]; ?></p>
    <p><strong>Nota 4:</strong> <?php echo $fila["nota4"]; ?></p>
    
    <p><strong>Promedio:</strong> <?php echo number_format($fila["promedio"],2); ?></p>

    <br>
    <a href="index.php?accion=ingresarNotas">Ingresar más notas</a>
</div>

</body>
</html>