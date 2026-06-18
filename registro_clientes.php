<?php
session_start();
if (!isset($_SESSION['usuario_valido'])) {
    header("Location: index.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Registrar Cliente - Taller Automotriz</title>
    <link rel="stylesheet" href="estilo_menu.css">
    <style>
        .form-registro {
            background-color: #262626; padding: 30px; border-radius: 8px;
            max-width: 500px; border-top: 5px solid #ff5722; margin-top: 20px;
        }
        .form-registro input {
            width: 100%; padding: 10px; margin-top: 5px; margin-bottom: 15px;
            background-color: #333; border: 1px solid #404040; color: white; border-radius: 4px;
        }
    </style>
</head>
<body>
    <div class="dashboard-container">
        <aside class="sidebar">
            <div class="logo">⚙️ TALLER</div>
            <nav class="nav-links">
                <a href="menu.php">💡 Inicio</a>
                <a href="registro_vehiculos.php">🚗 Registrar Vehículo</a>
                <a href="tabla_vehiculos.php">📋 Lista de Vehículos</a>
                <a href="registro_clientes.php" class="active">👤 Registrar Cliente</a>
                <a href="tabla_inventario.php">📦 Inventario</a>
                <a href="cerrar_sesion.php" class="logout-btn">🚪 Cerrar Sesión</a>
            </nav>
        </aside>

        <main class="main-content">
            <header class="top-bar"><h2>Registro de Nuevo Cliente</h2></header>
            <form action="guardar_cliente.php" method="POST" class="form-registro">
                <label>Nombre Completo:</label>
                <input type="text" name="nombre" required placeholder="Ej. Juan Pérez">
                <label>Teléfono:</label>
                <input type="text" name="telefono" required placeholder="Ej. 7471234567">
                <label>Correo Electrónico:</label>
                <input type="email" name="correo" placeholder="Ej. juan@correo.com">
                <button type="submit" class="btn" style="width: 100%;">Guardar Cliente</button>
            </form>
        </main>
    </div>
</body>
</html>