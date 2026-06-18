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
    <title>Inventario - Taller Automotriz</title>
    <link rel="stylesheet" href="estilo_menu.css">
    <style>
        .tabla-datos {
            width: 100%; border-collapse: collapse; background-color: #262626;
            border-radius: 8px; overflow: hidden; box-shadow: 0 10px 20px rgba(0,0,0,0.5); margin-top: 20px;
        }
        .tabla-datos th, .tabla-datos td { padding: 15px; text-align: left; border-bottom: 1px solid #404040; color: #cccccc; }
        .tabla-datos th { background-color: #ff5722; color: white; text-transform: uppercase; font-size: 14px; }
        .tabla-datos tr:hover { background-color: #333333; }
        .btn-nuevo { float: right; margin-bottom: 15px; }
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
            <header class="top-bar">
                <h2>Inventario de Refacciones</h2>
            </header>
            
            <a href="registro_inventario.php" class="btn btn-nuevo">+ Registrar Pieza</a>
            
            <table class="tabla-datos">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Pieza</th>
                        <th>Cantidad</th>
                        <th>Precio Unidad ($)</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $conex = mysqli_connect("localhost", "root", "", "taller_automotriz");
                    $sql = "SELECT * FROM inventario_refacciones";
                    $resultado = $conex->query($sql);

                    if ($resultado->num_rows > 0) {
                        while ($fila = $resultado->fetch_assoc()) {
                            echo "<tr>";
                            echo "<td>" . $fila['id'] . "</td>";
                            echo "<td>" . htmlspecialchars($fila['nombre_pieza']) . "</td>";
                            echo "<td>" . $fila['cantidad_disponible'] . " u.</td>";
                            echo "<td>$" . number_format($fila['precio_unidad'], 2) . "</td>";
                            echo "</tr>";
                        }
                    } else {
                        echo "<tr><td colspan='4' style='text-align:center;'>Inventario vacío.</td></tr>";
                    }
                    $conex->close();
                    ?>
                </tbody>
            </table>
        </main>
    </div>
</body>
</html>