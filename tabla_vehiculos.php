<?php
session_start();
if (!isset($_SESSION['usuario_valido'])) {
    header("Location: index.php");
    exit();
}

// 1. Conexión a la base de datos
$conex = mysqli_connect("localhost", "root", "", "taller_automotriz");
if ($conex->connect_error) {
    die("Error de conexión: " . $conex->connect_error);
}

// 2. Lógica del buscador
$where = "";
$busqueda = "";
if (isset($_GET['buscar']) && !empty($_GET['buscar'])) {
    // Escapamos el texto para seguridad
    $busqueda = $conex->real_escape_string($_GET['buscar']);
    // Usamos LIKE para buscar coincidencias parciales
    $where = "WHERE placa LIKE '%$busqueda%' OR marca LIKE '%$busqueda%' OR falla_reportada LIKE '%$busqueda%'";
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Lista de Vehículos - Taller</title>
    <link rel="stylesheet" href="estilo_menu.css">
    <style>
        .tabla-container { margin-top: 20px; overflow-x: auto; }
        .tabla-datos { width: 100%; border-collapse: collapse; background-color: #262626; border-radius: 8px; overflow: hidden; box-shadow: 0 10px 20px rgba(0,0,0,0.5); }
        .tabla-datos th, .tabla-datos td { padding: 15px; text-align: left; border-bottom: 1px solid #404040; color: #cccccc; }
        .tabla-datos th { background-color: #ff5722; color: white; text-transform: uppercase; font-size: 14px; }
        .tabla-datos tr:hover { background-color: #333333; }
        .btn-eliminar { background-color: #d32f2f; color: white; padding: 6px 12px; text-decoration: none; border-radius: 4px; font-weight: bold; font-size: 13px; text-transform: uppercase; }
        .btn-eliminar:hover { background-color: #b71c1c; }
        
        /* Diseño de la barra de búsqueda */
        .barra-busqueda { display: flex; margin-bottom: 20px; gap: 10px; }
        .barra-busqueda input { flex: 1; padding: 10px; border-radius: 4px; border: 1px solid #404040; background-color: #333; color: white; }
        .btn-buscar { background-color: #ff5722; color: white; border: none; padding: 10px 20px; border-radius: 4px; cursor: pointer; font-weight: bold; }
        .btn-limpiar { background-color: #555; color: white; text-decoration: none; padding: 10px 20px; border-radius: 4px; font-weight: bold; }
    </style>
</head>
<body>
    <div class="dashboard-container">
        
        <aside class="sidebar">
            <div class="logo">⚙️ TALLER</div>
            <nav class="nav-links">
                <a href="menu.php">💡 Inicio</a>
                <a href="registro_vehiculos.php">🚗 Registrar Vehículo</a>
                <a href="tabla_vehiculos.php" class="active">📋 Lista de Vehículos</a>
                <a href="registro_clientes.php">👤 Registrar Cliente</a>
                <a href="tabla_inventario.php">📦 Inventario</a>
                <a href="cerrar_sesion.php" class="logout-btn">🚪 Cerrar Sesión</a>
            </nav>
        </aside>

        <main class="main-content">
            <header class="top-bar">
                <h2>Directorio de Vehículos en Taller</h2>
            </header>

            <form method="GET" action="tabla_vehiculos.php" class="barra-busqueda">
                <input type="text" name="buscar" placeholder="Buscar por placa, marca o falla..." value="<?php echo htmlspecialchars($busqueda); ?>">
                <button type="submit" class="btn-buscar">🔍 Buscar</button>
                <?php if($busqueda != ""): ?>
                    <a href="tabla_vehiculos.php" class="btn-limpiar">✖ Limpiar</a>
                <?php endif; ?>
            </form>

            <div class="tabla-container">
                <table class="tabla-datos">
                    <thead>
                        <tr>
                            <th>ID</th><th>Placa</th><th>Marca</th><th>Modelo</th><th>Falla Reportada</th><th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        // 3. Ejecutar la consulta con o sin el filtro WHERE
                        $sql = "SELECT * FROM vehiculos $where";
                        $resultado = $conex->query($sql);

                        if ($resultado->num_rows > 0) {
                            while ($fila = $resultado->fetch_assoc()) {
                                echo "<tr>";
                                echo "<td>" . $fila['id'] . "</td>";
                                echo "<td>" . htmlspecialchars($fila['placa']) . "</td>";
                                echo "<td>" . htmlspecialchars($fila['marca']) . "</td>";
                                echo "<td>" . htmlspecialchars($fila['modelo']) . "</td>";
                                echo "<td>" . htmlspecialchars($fila['falla_reportada']) . "</td>";
                                echo "<td><a href='eliminar_vehiculo.php?id=" . $fila['id'] . "' class='btn-eliminar' onclick='return confirm(\"¿Eliminar vehículo?\");'>Eliminar</a></td>";
                                echo "</tr>";
                            }
                        } else {
                            echo "<tr><td colspan='6' style='text-align:center;'>No se encontraron vehículos.</td></tr>";
                        }
                        $conex->close();
                        ?>
                        
                    </tbody>

                </table>
            </div>
        </main>
    </div>
</body>
</html>