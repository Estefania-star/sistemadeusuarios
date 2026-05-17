<?php
// 1. Iniciar la sesión para poder usar $_SESSION
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// 2. Verificar que el usuario esté logueado y que los datos vengan por POST
if (!isset($_SESSION['correo']) || $_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: index.php");
    exit();
}

// 3. Incluir tu archivo de conexión real
include("conexion.php");

// 4. Capturar los datos enviados desde el formulario de perfil
$cedula = $_SESSION['cedula']; 
$nuevo_nombre = trim($_POST['nombre']);
$nuevo_correo = trim($_POST['correo']);

// 5. Validar que los campos no vengan vacíos
if (empty($nuevo_nombre) || empty($nuevo_correo)) {
    $_SESSION['mensaje_error'] = "⚠️ Todos los campos son obligatorios.";
    header("Location: perfil.php");
    exit();
}

// 6. Preparar la consulta SQL en formato MySQLi
$sql = "UPDATE usuarios SET nombre = ?, correo = ? WHERE cedula = ?";
$stmt = $conexion->prepare($sql);

if ($stmt) {
    // Vinculamos los parámetros: 'sss' significa que los 3 datos son cadenas de texto (strings)
    // El orden es estricto: nombre ($nuevo_nombre), correo ($nuevo_correo), cedula ($cedula)
    $stmt->bind_param("sss", $nuevo_nombre, $nuevo_correo, $cedula);
    
    // Ejecutamos la consulta de forma segura
    if ($stmt->execute()) {
        // 7. Actualizamos las variables de sesión para que el panel se refresque con los datos nuevos
        $_SESSION['nombre'] = $nuevo_nombre;
        $_SESSION['correo'] = $nuevo_correo;

        // Guardamos el mensaje de éxito
        $_SESSION['mensaje_exito'] = "✓ ¡Datos actualizados correctamente!";
    } else {
        $_SESSION['mensaje_error'] = "⚠️ No se pudieron guardar los cambios en la base de datos.";
    }
    
    $stmt->close();
} else {
    $_SESSION['mensaje_error'] = "⚠️ Error interno al preparar la consulta: " . $conexion->error;
}

// 8. Redirección limpia hacia el panel de perfil
header("Location: perfil.php");
exit();
?>