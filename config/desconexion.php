<?php
// config/desconexion.php

// Cierra la conexión si la variable $conn fue definida en conexion.php
if (isset($conn) && $conn instanceof mysqli) {
    $conn->close();
}

// Comentario para cumplir con la Legibilidad:
// La desconexión se realiza para liberar recursos de la base de datos.
?>