<?php
// 1. Iniciamos la sesión antes de cualquier otra cosa
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// 2. Incluimos el puente a la base de datos
include 'conexion.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // 3. Capturamos los datos cuidando que se llamen IGUAL que en el formulario
    $correo = mysqli_real_escape_string($conexion, $_POST['correo']);
    $clave_ingresada = $_POST['password']; // Aquí usamos 'password' igual que el name del input

    // 4. Buscamos al usuario por su correo electrónico
    // (Asegúrate de que tu tabla se llame 'usuarios' y tu columna se llame 'correo')
    $sql = "SELECT * FROM usuarios WHERE correo = '$correo'";
    $resultado = mysqli_query($conexion, $sql);

    if ($usuario = mysqli_fetch_assoc($resultado)) {
        
        // 5. Verificamos si la clave escrita coincide con el HASH encriptado de la base de datos
        // (Asegúrate de que tu columna de la clave en MySQL se llame 'password')
        if (password_verify($clave_ingresada, $usuario['password'])) {
            
            // ¡ÉXITO! Guardamos los datos reales del usuario en la sesión
            $_SESSION['cedula'] = $usuario['cedula'];
            $_SESSION['nombre'] = $usuario['nombre'];
            $_SESSION['correo'] = $usuario['correo'];
            
            // Limpiamos cualquier rastro de errores anteriores
            unset($_SESSION['error_login']);
            
            // Lo mandamos directo a su perfil moderno
            header("Location: perfil.php");
            exit();
            
        } else {
            // La clave no coincide con el hash
            $_SESSION['error_login'] = "La contraseña ingresada es incorrecta.";
            header("Location: index.php");
            exit();
        }
    } else {
        // No encontramos ningún usuario registrado con ese correo
        $_SESSION['error_login'] = "El correo electrónico no se encuentra registrado.";
        header("Location: index.php");
        exit();
    }
} else {
    // Si intentan entrar al archivo directo desde la barra, los botamos al inicio
    header("Location: index.php");
    exit();
}
?>