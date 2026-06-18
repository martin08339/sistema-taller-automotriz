<?php
session_start();
include 'conexion.php'; // Usamos el archivo de conexión que ya tenías

// Verificamos si los datos llegaron por el método POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    
    // 1. Recibimos las variables del formulario
    $placa = $_POST['placa'];
    $marca = $_POST['marca'];
    $modelo = $_POST['modelo'];
    $falla = $_POST['falla'];

    // 2. Preparamos la instrucción SQL para la tabla 'vehiculos'
    $sql = "INSERT INTO vehiculos (placa, marca, modelo, falla_reportada) VALUES (?, ?, ?, ?)";
    $stmt = $conex->prepare($sql);
    
    // "ssss" significa que son 4 variables de texto (strings)
    $stmt->bind_param("ssss", $placa, $marca, $modelo, $falla);

    // 3. Ejecutamos y verificamos si se guardó
    if ($stmt->execute()) {
        // Mensaje de éxito y redirección al menú
        echo "<script>
                alert('Vehículo registrado correctamente en la base de datos');
                window.location.href = 'menu.php';
              </script>";
    } else {
        echo "Error al guardar: " . $stmt->error;
    }

    // 4. Cerramos conexiones
    $stmt->close();
    $conex->close();
}
?>