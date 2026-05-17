<?php
session_start(); // Se une a la sesión actual de la persona logueada
session_unset(); // Limpia todas las variables de la sesión (como la cédula y el nombre)
session_destroy(); // Destruye por completo la sesión en el servidor

// Te redirige automáticamente a la pantalla principal (tu formulario de login)
header("Location: index.php"); 
exit();
?>