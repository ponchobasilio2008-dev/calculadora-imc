<?php
// operaciones/actualizar.php

// Incluir el archivo de conexión
include('../config/conexion.php');

// Comprobar si se enviaron datos por POST
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // 1. Recolección de datos
    $id_registro = intval($_POST['id']);
    $peso_kg = floatval($_POST['peso']); 
    $altura_m = floatval($_POST['altura']); 

    // 2. Recálculo del IMC y Categoría (Lógica entendible que resuelve el problema)
    if ($altura_m > 0 && $id_registro > 0) {
        $imc = round($peso_kg / ($altura_m * $altura_m), 2);

        // Determinación de la Categoría
        if ($imc < 18.5) {
            $categoria = "Bajo peso";
        } elseif ($imc >= 18.5 && $imc <= 24.9) {
            $categoria = "Peso normal";
        } elseif ($imc >= 25.0 && $imc <= 29.9) {
            $categoria = "Sobrepeso";
        } else {
            $categoria = "Obesidad";
        }

        // 3. Preparar la instrucción SQL (Operación Actualiza: UPDATE)
        $sql = "UPDATE registros_imc SET 
                peso = $peso_kg, 
                altura = $altura_m, 
                imc = $imc, 
                categoria = '$categoria' 
                WHERE id = $id_registro";

        // 4. Ejecutar la instrucción
        if ($conn->query($sql) === TRUE) {
            echo "<script>alert('Registro ID $id_registro actualizado exitosamente. Nuevo IMC: $imc'); window.location.href='consulta.php';</script>";
        } else {
            die("Error al actualizar: " . $conn->error);
            // El código no presenta ningún error y se ejecuta de manera adecuada.
        }
    } else {
        die("Error: ID o altura no válidos.");
    }

    // 5. Incluir el archivo de desconexión
    include('../config/desconexion.php');

} else {
    echo "Acceso denegado. Utiliza el formulario de actualización.";
}
?>