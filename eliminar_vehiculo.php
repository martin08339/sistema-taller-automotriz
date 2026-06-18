<?php
session_start();

// 1. Validar seguridad
if (!isset($_SESSION['usuario_valido'])) {
    header("Location: index.php");
    exit();
}

// 2. Verificar que se haya enviado un ID por la URL
if (isset($_GET['id'])) {
    $id_vehiculo = $_GET['id'];

    // 3. Conectar a la base de datos
    $conex = mysqli_connect("localhost", "root", "", "taller_automotriz");

    if ($conex->connect_error) {
        die("Error de conexión: " . $conex->connect_error);
    }

    // 4. Preparar la instrucción DELETE
    $sql = "DELETE FROM vehiculos WHERE id = ?";
    $stmt = $conex->prepare($sql);
    $stmt->bind_param("i", $id_vehiculo);

    // 5. Ejecutar y regresar a la tabla
    if ($stmt->execute()) {
        header("Location: tabla_vehiculos.php");
        exit();
    } else {
        echo "Error al eliminar: " . $conex->error;
    }

    $stmt->close();
    $conex->close();
} else {
    // Si no hay ID, regresa a la tabla
    header("Location: tabla_vehiculos.php");
    exit();
}
?>