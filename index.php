<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Registro básico en PHP</title>
</head>
<body>

    <h1>Registro de Usuarios</h1>
    <p>Ingresa tu nombre para guardarlo en la base de datos.</p>

    <form action="guardar.php" method="POST">
        
        <label for="campo_nombre">Escribe tu nombre:</label>
        <input type="text" id="campo_nombre" name="nombre" required>
        
        <button type="submit">Guardar Nombre</button>

    </form>

</body>
</html>