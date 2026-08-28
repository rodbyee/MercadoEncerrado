<?php
// Datos de conexión a la base de datos
$host = "localhost";
$usuario = "root";
$password = ""; // pon aquí tu contraseña de MySQL si tienes una
$basedatos = "tienda";

// Crear la conexión
$conexion = new mysqli($host, $usuario, $password, $basedatos);

// Verificar si hubo error
if ($conexion->connect_error) {
    die("Error de conexión: " . $conexion->connect_error);
}

// Para que los acentos se vean bien
$conexion->set_charset("utf8");
?>