<?php
$host = "localhost";
$user = "root"; // Usuario por defecto de XAMPP
$pass = "";     // Por defecto XAMPP no tiene contraseña
$db   = "sistemadeperfildeusuario";

$conexion = mysqli_connect($host, $user, $pass, $db);

// Verificamos si la conexión funciona
if (!$conexion) {
    die("Error de conexión: " . mysqli_connect_error());
}
?>