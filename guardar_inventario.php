<?php
session_start();
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $pieza = $_POST['pieza'];
    $cantidad = $_POST['cantidad'];
    $precio = $_POST['precio'];

    $conex = mysqli_connect("localhost", "root", "", "taller_automotriz");
    
    $sql = "INSERT INTO inventario_refacciones (nombre_pieza, cantidad_disponible, precio_unidad) VALUES (?, ?, ?)";
    $stmt = $conex->prepare($sql);
    // "sid" = string, integer, double (decimal)
    $stmt->bind_param("sid", $pieza, $cantidad, $precio);

    if ($stmt->execute()) {
        header("Location: tabla_inventario.php");
        exit();
    } else {
        echo "Error: " . $stmt->error;
    }
    $stmt->close();
    $conex->close();
}
?>