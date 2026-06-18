<?php
session_start();
session_destroy(); // Borra las variables de sesión del servidor
header("Location: index.php"); // Expulsa al login
exit();
?>