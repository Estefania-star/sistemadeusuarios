<?php
// 1. Iniciar la sesión para pasar los mensajes de éxito o error
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// 2. Verificar sesión activa y que los datos vengan por POST
if (!isset($_SESSION['correo']) || $_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: index.php");
    exit();
}

// 3. Incluir la conexión a la base de datos
include("conexion.php");

$cedula = $_SESSION['cedula'];
$clave_actual = $_POST['clave_actual'];
$nueva_clave = $_POST['nueva_clave'];
$verificar_nueva = $_POST['verificar_nueva'];

// 4. Validaciones obligatorias
if (empty($clave_actual) || empty($nueva_clave) || empty($verificar_nueva)) {
    $_SESSION['mensaje_error'] = "⚠️ Todos los campos son obligatorios.";
    header("Location: perfil.php");
    exit();
}

if (strlen($nueva_clave) < 8) {
    $_SESSION['mensaje_error'] = "⚠️ Requisito mínimo: La nueva contraseña debe tener al menos 8 caracteres.";
    header("Location: perfil.php");
    exit();
}

if ($nueva_clave !== $verificar_nueva) {
    $_SESSION['mensaje_error'] = "⚠️ La nueva contraseña y la confirmación no coinciden.";
    header("Location: perfil.php");
    exit();
}

try {
    // 5. Buscar la contraseña actual en la base de datos para verificarla
    $sql = "SELECT password FROM usuarios WHERE cedula = ?";
    $stmt = $conexion->prepare($sql);
    $stmt->bind_param("s", $cedula);
    $stmt->execute();
    $resultado = $stmt->get_result();
    
    if ($resultado->num_rows === 1) {
        $usuario = $resultado->fetch_assoc();
        
        // 6. Verificar usando la función segura password_verify
        if (password_verify($clave_actual, $usuario['password'])) {
            
            // 7. Encriptar la nueva contraseña antes de guardarla
            $nueva_clave_encriptada = password_hash($nueva_clave, PASSWORD_BCRYPT);
            
            // 8. Actualizar en la base de datos
            $sql_update = "UPDATE usuarios SET password = ? WHERE cedula = ?";
            $stmt_update = $conexion->prepare($sql_update);
            $stmt_update->bind_param("ss", $nueva_clave_encriptada, $cedula);
            
            if ($stmt_update->execute()) {
                $_SESSION['mensaje_exito'] = "✓ ¡Contraseña modificada con éxito!";
            } else {
                $_SESSION['mensaje_error'] = "⚠️ No se pudo actualizar la contraseña en el sistema.";
            }
            $stmt_update->close();
            
        } else {
            $_SESSION['mensaje_error'] = "⚠️ La contraseña actual es incorrecta.";
        }
    } else {
        $_SESSION['mensaje_error'] = "⚠️ Usuario no encontrado.";
    }
    $stmt->close();

} catch (Exception $e) {
    $_SESSION['mensaje_error'] = "⚠️ Error en el sistema: " . $e->getMessage();
}

// 9. Redirección limpia de vuelta al panel
header("Location: perfil.php");
exit();
?>