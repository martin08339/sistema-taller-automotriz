<?php
$conex = mysqli_connect("localhost", "root", "", "taller_automotriz");

if($conex->connect_error){
    die("Error de conexión: " . $conex->connect_error);
}
?>