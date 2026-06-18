<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Taller Automotriz</title>
    <link rel="stylesheet" href="estilo.css">
</head>
<body>

    <div class="login-container">
        <div class="icono-taller">⚙️</div>
        <h2>Taller Automotriz</h2>
        
        <form action="Validar.php" method="POST">
            
            <div class="form-group">
                <label for="usuario">Usuario:</label>
                <input type="text" id="usuario" name="usuario" required placeholder="Ingresa tu usuario">
            </div>
            
            <div class="form-group">
                <label for="password">Contraseña:</label>
                <input type="password" id="password" name="password" required placeholder="••••••••">
            </div>
            
            <button type="submit">Ingresar al Sistema</button>
            
        </form>
    </div>

</body>
</html>