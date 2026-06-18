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
    <title>Registrar Refacción - Taller</title>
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
                <a href="registro_clientes.php">👤 Registrar Cliente</a>
                <a href="tabla_inventario.php" class="active">📦 Inventario</a>
                <a href="cerrar_sesion.php" class="logout-btn">🚪 Cerrar Sesión</a>
            </nav>
        </aside>

        <main class="main-content">
            <header class="top-bar"><h2>Agregar Nueva Refacción</h2></header>
            <form action="guardar_inventario.php" method="POST" class="form-registro">
                <label>Nombre de la Pieza:</label>
                <input type="text" name="pieza" required placeholder="Ej. Filtro de Aceite">
                <label>Cantidad Disponible:</label>
                <input type="number" name="cantidad" required placeholder="Ej. 10">
                <label>Precio por Unidad ($):</label>
                <input type="number" step="0.01" name="precio" required placeholder="Ej. 250.50">
                <button type="submit" class="btn" style="width: 100%;">Guardar en Inventario</button>
            </form>
        </main>
    </div>
</body>
</html>