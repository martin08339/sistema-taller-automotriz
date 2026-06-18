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
    <title>Registrar Vehículo - Taller Automotriz</title>
    <link rel="stylesheet" href="estilo_menu.css">
    <style>
        .form-registro {
            background-color: #262626; padding: 30px; border-radius: 8px;
            max-width: 500px; border-top: 5px solid #ff5722; margin-top: 20px;
        }
        .form-registro input, .form-registro textarea, .form-registro select {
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
                <a href="registro_vehiculos.php" class="active">🚗 Registrar Vehículo</a>
                <a href="tabla_vehiculos.php">📋 Lista de Vehículos</a>
                <a href="registro_clientes.php">👤 Registrar Cliente</a>
                <a href="tabla_inventario.php">📦 Inventario</a>
                <a href="cerrar_sesion.php" class="logout-btn">🚪 Cerrar Sesión</a>
            </nav>
        </aside>

        <main class="main-content">
            <header class="top-bar"><h2>Ingreso de Nuevo Vehículo</h2></header>

            <form action="guardar_vehiculo.php" method="POST" class="form-registro">
                <label>Propietario / Cliente:</label>
                <select name="id_cliente" required>
                    <option value="">-- Selecciona un cliente --</option>
                    <?php
                    $conex = mysqli_connect("localhost", "root", "", "taller_automotriz");
                    $res_clientes = $conex->query("SELECT id, nombre_completo FROM clientes");
                    while($cli = $res_clientes->fetch_assoc()) {
                        echo "<option value='".$cli['id']."'>".$cli['nombre_completo']."</option>";
                    }
                    $conex->close();
                    ?>
                </select>

                <label>Placa:</label>
                <input type="text" name="placa" required placeholder="Ej. GRO-45-12">

                <label>Marca:</label>
                <input type="text" name="marca" required placeholder="Ej. Nissan">

                <label>Modelo (Año):</label>
                <input type="text" name="modelo" required placeholder="Ej. NP300 2018">

                <label>Falla Reportada:</label>
                <textarea name="falla" rows="4" required placeholder="Describe el problema mecánico..."></textarea>

                <button type="submit" class="btn" style="width: 100%;">Guardar Registro</button>
            </form>
        </main>
    </div>
</body>
</html>