<!DOCTYPE html>
<html>
<head>
    <title>Login</title>
    <link rel="stylesheet" href="vistas/css/estilos.css">
</head>
<body>

<div class="contenedor">
    <h2>Login Sistema de Notas</h2>

    <form method="POST" action="index.php?accion=validar">
        <input type="text" name="usuario" placeholder="Usuario" required>
        <input type="password" name="clave" placeholder="Contraseña" required>
        <button type="submit">Ingresar</button>
    </form>
</div>

</body>
</html>