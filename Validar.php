<?php
$conex = mysqli_connect("localhost", "root", "", "taller_automotriz");

if($conex->connect_error){
    die("Error de conexión: " . $conex->connect_error);
}
?>
<?php
session_start(); 
include 'conexion.php'; 

$user = $_POST['usuario'];
$pass = $_POST['password'];


$sql = "SELECT * FROM usuarios WHERE usuario = '$user' AND password = '$pass'";
$resultado = $conex->query($sql);

if ($resultado->num_rows > 0) {
    
    $_SESSION['usuario_valido'] = $user;
    header("Location: menu.php");
    exit();
} else {
    
    echo "<script>
            alert('Usuario o contraseña incorrectos');
            window.location.href = 'index.php';
          </script>";
}
$conex->close();
?>