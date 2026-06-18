<?php
session_start();
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre = $_POST['nombre'];
    $telefono = $_POST['telefono'];
    $correo = $_POST['correo'];

    $conex = mysqli_connect("localhost", "root", "", "taller_automotriz");
    
    $sql = "INSERT INTO clientes (nombre_completo, telefono, correo) VALUES (?, ?, ?)";
    $stmt = $conex->prepare($sql);
    $stmt->bind_param("sss", $nombre, $telefono, $correo);

    if ($stmt->execute()) {
        echo "<script>alert('Cliente guardado exitosamente'); window.location.href = 'menu.php';</script>";
    } else {
        echo "Error: " . $stmt->error;
    }
    $stmt->close();
    $conex->close();
}
?>