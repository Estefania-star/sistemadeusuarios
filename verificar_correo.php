<?php
include("conexion.php"); 

if (isset($_POST['correo'])) {
    // Limpiamos la variable para evitar problemas de seguridad
    $correo = mysqli_real_escape_string($conexion, $_POST['correo']);
    
    $consulta = "SELECT * FROM usuarios WHERE correo = '$correo'";
    $resultado = mysqli_query($conexion, $consulta);
    
    if (mysqli_num_rows($resultado) > 0) {
        echo "existe"; // Enviamos esta respuesta si ya está en la base de datos
    } else {
        echo "libre";
    }
}
?>