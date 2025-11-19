<?php
// Configuración de la base de datos
$host = "localhost";      // usualmente localhost
$usuario = "root";        // tu usuario de MySQL
$password = "";           // tu contraseña de MySQL
$baseDatos = "proyecto";  // nombre de tu base de datos

// Crear conexión
$conexion = new mysqli($host, $usuario, $password, $baseDatos);

// Revisar conexión
if ($conexion->connect_error) {
    die("Error de conexión: " . $conexion->connect_error);
}

// Establecer charset
$conexion->set_charset("utf8");
?>
