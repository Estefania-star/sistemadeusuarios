<?php
include 'conexion.php';

$mensaje = "";
$titulo = "";
$tipo_alerta = ""; // Esta variable controla si es éxito o error para el diseño

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $cedula = $_POST['cedula'];
    $nombre = $_POST['nombre'];
    $correo = $_POST['correo'];
    $clave_plana = $_POST['clave']; 

    // 2. Y AQUÍ ABAJO LO ENCRIPTAMOS: Esta línea va justo después de recibir los datos
    $clave = password_hash($clave_plana, PASSWORD_DEFAULT);

    // 1. Evitamos el error fatal de "entrada duplicada" revisando si existe antes
    $check = "SELECT * FROM usuarios WHERE cedula = '$cedula'";
    $res_check = mysqli_query($conexion, $check);

    if (mysqli_num_rows($res_check) > 0) {
        $titulo = "⚠️ Error de Registro";
        $mensaje = "La cédula <b>$cedula</b> ya está registrada.";
        $tipo_alerta = "error";
    } else {
        // 2. Si no existe, lo guardamos usando 'password' como tu base de datos
        $sql = "INSERT INTO usuarios (cedula, nombre, correo, password) VALUES ('$cedula', '$nombre', '$correo', '$clave')";
        if (mysqli_query($conexion, $sql)) {
            $titulo = "¡Registro Exitoso! 🎉";
            $mensaje = "Tu cuenta de huésped en la Hacienda El Legado ha sido creada correctamente.";
            $tipo_alerta = "exito";
        } else {
            $titulo = "⚠️ Error Interno";
            $mensaje = "No se pudo guardar la información en la base de datos.";
            $tipo_alerta = "error";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Confirmación - Hacienda El Legado</title>
    <link rel="stylesheet" href="estilos.css">
</head>
<body class="pantalla-mensaje-centrado">

    <div class="contenedor-centrado-absoluto">
        
        <div class="tarjeta-mensaje-exito">
            <h2 class="titulo-exito"><?php echo $titulo; ?></h2>
            <p class="texto-exito"><?php echo $mensaje; ?></p>
            
            <div class="bloque-boton">
                <?php if ($tipo_alerta == "exito"): ?>
                    <a href="index.php" class="boton-ir-login">Ir al Inicio de Sesión</a>
                <?php else: ?>
                    <a href="javascript:history.back()" class="boton-ir-login" style="background-color: #c62828;">Volver a intentar</a>
                <?php endif; ?>
            </div>
        </div>

    </div>

</body>
</html>