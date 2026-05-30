<?php
$host = "sql104.infinityfree.com";
$usuario = "if0_42052347";
$password = "McxKt4ZR8TU";
$base_datos = "if0_42052347_contacto";

$conexion = mysqli_connect($host, $usuario, $password, $base_datos);

if (!$conexion) {
    die("Error de conexión: " . mysqli_connect_error());
}
?>