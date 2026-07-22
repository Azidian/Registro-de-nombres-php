<?php
// Atrapar el nombre que el usuario escribió en el formulario
$nombre = $_POST["nombre"];

// Conectarse a MySQL
require 'conexion.php'; // Carga la conexión

// Sentencia SQL usando un marcador de posición (:marcador)
$sql = "INSERT INTO usuarios (nombre) VALUES (:marcador)";
$consulta = $conexion->prepare($sql);

// Ejecutar la sentencia cambiando el ':marcador' por el nombre real
$consulta->execute([":marcador" => $nombre]);

//Mostrar un mensaje en pantalla
echo "¡Nombre guardado con éxito!";
?>