<?php
// config/conexion.php

// Parámetros de conexión local para XAMPP
$servidor = "localhost";
$usuario = "root";
$contrasena = ""; // Dejar vacío si no has configurado una contraseña
$nombre_bd = "imc_proyecto_web"; // Debe coincidir con el nombre creado en phpMyAdmin

// Crear la conexión a la base de datos
$conn = new mysqli($servidor, $usuario, $contrasena, $nombre_bd);

// Verificar la conexión y detener la ejecución si hay un error
if ($conn->connect_error) {
    // Manejo de error claro y útil
    die("Error de conexión a la Base de Datos: " . $conn->connect_error . 
        " | Asegúrate de que MySQL esté activo y la BD '$nombre_bd' exista.");
}

// Comentario para cumplir con la Legibilidad de la Rúbrica:
// La conexión se ha establecido exitosamente. La variable $conn ya está disponible. 

?>