<?php
// operaciones/consulta.php

// Incluir el archivo de conexión
include('../config/conexion.php'); 

// 1. Preparar la instrucción SQL (Operación Consulta: SELECT)
// Se selecciona la información relevante para mostrar al usuario.
$sql = "SELECT id, nombre, peso, altura, imc, categoria, fecha_registro FROM registros_imc ORDER BY fecha_registro DESC";
$resultado = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Consulta de Registros IMC</title>
    <link rel="stylesheet" href="../style.css">
</head>
<body>
    <header class="main-header">
        <h1>Consulta de Registros IMC</h1>
        <nav>
            <a href="../index.html">Inicio (Información)</a>
            <a href="../calculadora.html">Calculadora IMC</a>
            <a href="consulta.php">Ver Registros</a>
            <a href="../informacion_detallada.html">Detalles Científicos</a>
        </nav>
    </header>

    <main class="content-container">
        <section class="data-table">
            <h2>Registros de IMC Guardados</h2>
            <?php
            // 2. Verificar si se encontraron resultados
            if ($resultado->num_rows > 0) {
                echo "<table class='data-display'>";
                echo "<thead><tr><th>ID</th><th>Nombre</th><th>Peso (kg)</th><th>Altura (m)</th><th>IMC</th><th>Categoría</th><th>Fecha Registro</th><th>Acciones</th></tr></thead>";
                echo "<tbody>";

                // 3. Iterar sobre los resultados y mostrarlos en filas
                while($fila = $resultado->fetch_assoc()) {
                    echo "<tr>";
                    echo "<td>" . $fila["id"] . "</td>";
                    echo "<td>" . htmlspecialchars($fila["nombre"]) . "</td>";
                    echo "<td>" . $fila["peso"] . "</td>";
                    echo "<td>" . $fila["altura"] . "</td>";
                    echo "<td>" . $fila["imc"] . "</td>";
                    echo "<td>" . $fila["categoria"] . "</td>";
                    echo "<td>" . $fila["fecha_registro"] . "</td>";
                    // 4. Enlaces para Operación Actualiza y Elimina (preparación para el futuro)
                    echo "<td>";
                    echo "<a href='actualizar_form.php?id=" . $fila["id"] . "'>Actualizar</a> | ";
                    echo "<a href='eliminar.php?id=" . $fila["id"] . "' onclick='return confirm(\"¿Estás seguro de que quieres eliminar este registro?\")'>Eliminar</a>";
                    echo "</td>";
                    echo "</tr>";
                }
                echo "</tbody>";
                echo "</table>";
            } else {
                echo "<p>No hay registros de IMC guardados en la base de datos.</p>";
            }

            // 5. Incluir el archivo de desconexión
            include('../config/desconexion.php');
            ?>
        </section>
        <p class="back-link"><a href="../index.html">← Volver a la página principal</a></p>
    </main>
    
    <footer>
        <p>Consulta realizada en: <?php echo date("d/m/Y H:i:s"); ?></p>
    </footer>
</body>
</html>