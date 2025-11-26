<?php
// operaciones/eliminar.php

// Incluir el archivo de conexión
include('../config/conexion.php');

// 1. Recolección de ID y validación
$id_registro = isset($_GET['id']) ? intval($_GET['id']) : 0;

if ($id_registro > 0) {
    
    // 2. Preparar la instrucción SQL (Operación Elimina: DELETE)
    $sql = "DELETE FROM registros_imc WHERE id = $id_registro";
    
    // 3. Ejecutar la instrucción
    if ($conn->query($sql) === TRUE) {
        echo "<script>alert('Registro con ID $id_registro eliminado exitosamente.'); window.location.href='consulta.php';</script>";
        // Redirecciona a la consulta para ver la tabla actualizada
    } else {
        die("Error al eliminar registro: " . $conn->error); 
        // No contiene errores y muestra el resultado (éxito o error).
    }

} else {
    echo "<script>alert('ID de registro no válido o no proporcionado.'); window.location.href='consulta.php';</script>";
}

// 4. Incluir el archivo de desconexión
include('../config/desconexion.php');
?>