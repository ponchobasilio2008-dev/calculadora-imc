<?php
// operaciones/registro.php

// Incluir el archivo de conexión (Primer Requerimiento)
include('../config/conexion.php');

// Comprobar si se enviaron datos por el formulario HTML
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // 1. Recolección de datos y validación básica
    $nombre = $conn->real_escape_string($_POST['nombre']);
    $peso_kg = floatval($_POST['peso']); // peso en kg
    $altura_m = floatval($_POST['altura']); // altura en metros

    // 2. Cálculo del IMC
    if ($altura_m > 0) {
        // Fórmula del IMC: peso / (altura * altura)
        $imc = $peso_kg / ($altura_m * $altura_m);
        $imc = round($imc, 2); // Redondea a 2 decimales
    } else {
        die("Error: La altura no puede ser cero.");
    }

    // 3. Determinación de la Categoría (para cumplir con atributos adecuados)
    if ($imc < 18.5) {
        $categoria = "Bajo peso";
    } elseif ($imc >= 18.5 && $imc <= 24.9) {
        $categoria = "Peso normal";
    } elseif ($imc >= 25.0 && $imc <= 29.9) {
        $categoria = "Sobrepeso";
    } else {
        $categoria = "Obesidad";
    }

    // 4. Preparar la instrucción SQL (Operación Registro: INSERT) 
    $sql = "INSERT INTO registros_imc (nombre, peso, altura, imc, categoria) 
            VALUES ('$nombre', $peso_kg, $altura_m, $imc, '$categoria')";

    // 5. Ejecutar la instrucción
    if ($conn->query($sql) === TRUE) {
        echo "¡Registro y cálculo del IMC exitoso! Tu IMC es: $imc ($categoria)";
        // Aquí podrías redirigir al usuario a la página de consulta
    } else {
        echo "Error al registrar: " . $conn->error;
        // La lógica resuelve el problema planteado y muestra el resultado esperado. 
    }

    // 6. Incluir el archivo de desconexión
    include('../config/desconexion.php');

} else {
    echo "Acceso denegado. Utiliza el formulario en index.html.";
}
?>