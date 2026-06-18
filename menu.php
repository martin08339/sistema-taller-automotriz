<?php
session_start();

if (!isset($_SESSION['usuario_valido'])) {
    header("Location: index.php");
    exit();
}

// Conexión a la base de datos para sacar las estadísticas
$conex = mysqli_connect("localhost", "root", "", "taller_automotriz");

// Consultas COUNT para contar cuántos registros hay en cada tabla
$total_vehiculos = $conex->query("SELECT COUNT(*) as total FROM vehiculos")->fetch_assoc()['total'];
$total_clientes = $conex->query("SELECT COUNT(*) as total FROM clientes")->fetch_assoc()['total'];
$total_piezas = $conex->query("SELECT SUM(cantidad_disponible) as total FROM inventario_refacciones")->fetch_assoc()['total'];
// Si el inventario está vacío, ponemos un 0 por defecto
if($total_piezas == null) $total_piezas = 0; 

$conex->close();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panel de Control - Taller Automotriz</title>
    <link rel="stylesheet" href="estilo_menu.css">
    <style>
        /* Estilos extra para las estadísticas numéricas */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 20px;
            margin-bottom: 40px;
        }
        .stat-box {
            background-color: #333333;
            padding: 20px;
            border-radius: 8px;
            text-align: center;
            border: 1px solid #404040;
        }
        .stat-box h3 {
            color: #aaaaaa;
            font-size: 14px;
            text-transform: uppercase;
            margin-bottom: 10px;
        }
        .stat-box .numero {
            color: #ff5722;
            font-size: 36px;
            font-weight: bold;
        }
    </style>
</head>
<body>

    <div class="dashboard-container">
        
        <aside class="sidebar">
            <div class="logo">⚙️ TALLER</div>
            <nav class="nav-links">
                <a href="menu.php" class="active">💡 Inicio</a>
                <a href="registro_vehiculos.php">🚗 Registrar Vehículo</a>
                <a href="tabla_vehiculos.php">📋 Lista de Vehículos</a>
                <a href="registro_clientes.php">👤 Registrar Cliente</a>
                <a href="tabla_inventario.php">📦 Inventario</a>
                <a href="cerrar_sesion.php" class="logout-btn">🚪 Cerrar Sesión</a>
            </nav>
        </aside>

        <main class="main-content">
            <header class="top-bar">
                <h2>Panel de Administración</h2>
                <div class="user-info">
                    Mecánico activo: <strong><?php echo htmlspecialchars($_SESSION['usuario_valido']); ?></strong>
                </div>
            </header>

            <section class="stats-grid">
                <div class="stat-box">
                    <h3>Vehículos en Taller</h3>
                    <div class="numero"><?php echo $total_vehiculos; ?></div>
                </div>
                <div class="stat-box">
                    <h3>Clientes Registrados</h3>
                    <div class="numero"><?php echo $total_clientes; ?></div>
                </div>
                <div class="stat-box">
                    <h3>Piezas en Stock</h3>
                    <div class="numero"><?php echo $total_piezas; ?></div>
                </div>
            </section>

            <section class="cards-grid">
                
                <div class="card">
                    <h3>Registrar Entrada</h3>
                    <p>Captura las placas, marca, modelo y falla reportada de un vehículo nuevo.</p>
                    <a href="registro_vehiculos.php" class="btn">Abrir Formulario</a>
                </div>

                <div class="card">
                    <h3>Directorio de Clientes</h3>
                    <p>Registra nuevos clientes y administra su información de contacto.</p>
                    <a href="registro_clientes.php" class="btn">Nuevo Cliente</a>
                </div>

                <div class="card">
                    <h3>Gestión de Inventario</h3>
                    <p>Revisa las piezas disponibles o agrega nuevas refacciones al sistema.</p>
                    <a href="tabla_inventario.php" class="btn">Ver Inventario</a>
                </div>

            </section>
        </main>

    </div>

</body>
</html> 