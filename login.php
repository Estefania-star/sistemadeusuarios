<?php
// Iniciamos la sesión en la primera línea para poder capturar errores de login
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hacienda El Legado - Bienvenidos</title>
    <link rel="stylesheet" href="estilos.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
</head>
<body class="pantalla-inicio">

    <div class="contenedor-bienvenida">
        
        <div class="seccion-info">
            <div>
                <h1>Hacienda El Legado</h1>
                <p class="subtitulo">Naturaleza, aventura y descanso en un solo lugar.</p>
                
                <div class="actividades-lista">
                    <div class="actividad-item">
                        <strong>⚽ Áreas Deportivas:</strong> Canchas de fútbol reglamentarias para disfrutar con amigos o eventos corporativos.
                    </div>
                    <div class="actividad-item">
                        <strong>🐴 Cabalgatas Guiadas:</strong> Rutas ecológicas diseñadas para conectar con la naturaleza y paisajes únicos.
                    </div>
                    <div class="actividad-item">
                        <strong>🏊 Piscinas con Vista:</strong> Relájate en nuestras piscinas con diseño infinito y una panorámica espectacular hacia el valle.
                    </div>
                    <div class="actividad-item">
                        <strong>⛺ Zona de Camping:</strong> Espacios seguros bajo las estrellas con todas las comodidades rústicas que necesitas.
                    </div>
                    <div class="actividad-item">
                        <strong>💼 Salones Corporativos:</strong> Espacios equipados para reuniones de trabajo o talleres en un entorno inspirador.
                    </div>
                </div>
            </div>
            
            <p class="nota-pie">
                Para poder reservar cualquiera de estas actividades y gestionar tu estancia, necesitas formar parte de nuestro club exclusivo.
            </p>
        </div>

        <div class="seccion-formulario">
            
            <h3>🔑 Iniciar Sesión</h3>
            
            <?php if (isset($_SESSION['error_login'])): ?>
                <div class="alerta-error">
                    <strong>⚠️ Error:</strong> <?php echo $_SESSION['error_login']; ?>
                </div>
            <?php 
                // Borramos el error inmediatamente para que no se quede pegado al recargar
                unset($_SESSION['error_login']); 
                endif; 
            ?>

            <p class="descripcion-form">
                Ingresa tus credenciales para acceder a tu panel de huésped.
            </p>
            
            <form action="validar_login.php" method="POST">
                <div class="grupo-input">
                    <label>Correo Electrónico</label>
                    <input type="email" name="correo" required placeholder="correo@ejemplo.com">
                </div>
                
                <div class="grupo-input">
                    <label>Contraseña</label>
                    <input type="password" name="password" required placeholder="Ingresa tu clave">
                </div>
                
                <button type="submit" class="btn-login">
                    Ingresar al Sistema
                </button>
            </form>
            
            <hr class="separador">
            
            <div class="navegacion-inferior">
                <p>¿Aún no tienes cuenta en la Hacienda?</p>
                <a href="registro.php" class="btn-registro">
                    ¡Regístrate aquí!
                </a>
            </div>
        </div>

    </div>

</body>
</html>