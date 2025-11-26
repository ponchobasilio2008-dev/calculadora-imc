<?php
// operaciones/actualizar_form.php

// Incluir el archivo de conexión
include('../config/conexion.php'); 

// 1. Obtener el ID del registro a actualizar desde la URL
$id_registro = isset($_GET['id']) ? intval($_GET['id']) : 0;

if ($id_registro > 0) {
    // 2. Consultar el registro actual (SELECT individual)
    $sql_select = "SELECT nombre, peso, altura FROM registros_imc WHERE id = $id_registro";
    $resultado = $conn->query($sql_select);

    if ($resultado->num_rows > 0) {
        $registro = $resultado->fetch_assoc();
    } else {
        die("Registro no encontrado.");
    }

} else {
    die("ID de registro no válido.");
}

// 3. Incluir el archivo de desconexión (después de la consulta)
include('../config/desconexion.php');
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Actualizar Registro IMC</title>
    <link rel="stylesheet" href="../style.css">
</head>
<body>
    <header class="main-header">
        <h1>Actualizar Registro IMC (ID: <?php echo $id_registro; ?>)</h1>
    </header>

    <main class="content-container">
        
        <section class="registro-imc">
            <h2>Modificar Peso y Altura</h2>
            
            <form action="actualizar.php" method="POST">
                <input type="hidden" name="id" value="<?php echo $id_registro; ?>">
                
                <div class="form-group">
                    <label for="nombre">Nombre (Solo lectura):</label>
                    <input type="text" value="<?php echo htmlspecialchars($registro['nombre']); ?>" readonly>
                </div>

                <div class="form-group">
                    <label for="peso">Nuevo Peso (kg):</label>
                    <input type="number" id="peso" name="peso" step="0.01" min="1" required 
                           value="<?php echo $registro['peso']; ?>">
                </div>

                <div class="form-group">
                    <label for="altura">Nueva Altura (metros):</label>
                    <input type="number" id="altura" name="altura" step="0.01" min="0.5" max="3" required 
                           value="<?php echo $registro['altura']; ?>">
                </div>

                <button type="submit" class="btn-primary">
                    Guardar Cambios y Recalcular IMC
                </button>
            </form>
        </section>

        <p class="back-link"><a href="consulta.php">← Volver a la consulta de registros</a></p>

    </main>
</body>
</html>