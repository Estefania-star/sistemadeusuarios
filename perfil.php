<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Validación de sesión segura
if (!isset($_SESSION['correo'])) {
    header("Location: index.php");
    exit();
}

$nombreCompleto = isset($_SESSION['nombre']) ? $_SESSION['nombre'] : "Huésped Distinguido";
$cedulaUsuario = isset($_SESSION['cedula']) ? $_SESSION['cedula'] : "0000000000";
$correoUsuario = $_SESSION['correo'];

// Guardamos si hay algún mensaje en la sesión
$mensajeExito = isset($_SESSION['mensaje_exito']) ? $_SESSION['mensaje_exito'] : "";
$mensajeError = isset($_SESSION['mensaje_error']) ? $_SESSION['mensaje_error'] : "";

// Limpiamos la sesión de inmediato para evitar repeticiones al recargar con F5
unset($_SESSION['mensaje_exito']);
unset($_SESSION['mensaje_error']);

// LÓGICA DE CONTROL DE PESTAÑAS: Saber en cuál quedarse según el tipo de mensaje
$pestanaActiva = 'inicio'; // Por defecto va al inicio
if (!empty($mensajeExito) || !empty($mensajeError)) {
    // Si el mensaje es sobre contraseñas o claves, nos quedamos en la pestaña de seguridad
    if (strpos($mensajeExito, 'Contraseña') !== false || strpos($mensajeError, 'contraseña') !== false || strpos($mensajeError, 'Clave') !== false) {
        $pestanaActiva = 'seguridad';
    } else {
        // Si es de actualizar datos de nombre o correo, nos quedamos en perfil
        $pestanaActiva = 'perfil';
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panel de Control - Hacienda El Legado</title>
    <link rel="stylesheet" href="estilos.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
    <style>
        /* Ajuste rápido para centrar los bloques de mensajes FUERA de las tarjetas blancas */
        .contenedor-mensaje-externo {
            max-width: 600px; 
            margin: 0 auto 15px auto; 
            width: 100%;
        }
    </style>
</head>
<body class="body-dashboard">

    <nav class="barra-navegacion">
        <div class="marca-hacienda">🏡 Hacienda El Legado</div>
        <div class="menu-links">
            <button class="btn-pestana activa" onclick="cambiarPestana('inicio')">Inicio</button>
            <button class="btn-pestana" onclick="cambiarPestana('perfil')">Mi Perfil / Actualizar</button>
            <button class="btn-pestana" onclick="cambiarPestana('seguridad')">Cambiar Contraseña</button>
            <a href="logout.php" class="btn-cerrar-sesion">Cerrar Sesión</a>
        </div>
    </nav>

    <div class="contenedor-principal-dashboard">
        
        <div id="seccion-inicio" class="pestana-contenido">
            <div class="bloque-seccion">
                <h2>¡Bienvenido de vuelta, <?php echo htmlspecialchars($nombreCompleto); ?>!</h2>
                <p class="descripcion-seccion">Aquí tienes el desglose de tu información de credenciales registradas dentro de la plataforma:</p>
                
                <div class="grid-datos">
                    <div class="tarjeta-dato">
                        <span>Nombre Completo</span>
                        <p>👤 <?php echo htmlspecialchars($nombreCompleto); ?></p>
                    </div>
                    <div class="tarjeta-dato">
                        <span>Cédula de Identidad</span>
                        <p>🪪 <?php echo htmlspecialchars($cedulaUsuario); ?></p>
                    </div>
                    <div class="tarjeta-dato">
                        <span>Dirección de Correo</span>
                        <p>📧 <?php echo htmlspecialchars($correoUsuario); ?></p>
                    </div>
                </div>
            </div>

            <div class="bloque-seccion seccion-servicios">
                <h3 class="titulo-servicios">🌿 Servicios del Complejo Turístico</h3>
                <div class="grid-servicios">
                    <div class="item-servicio">
                        <div class="icono-servicio">⚽</div>
                        <strong>Áreas Deportivas</strong>
                        <p class="detalle-servicio">Canchas de fútbol reglamentarias.</p>
                    </div>
                    <div class="item-servicio">
                        <div class="icono-servicio">🐴</div>
                        <strong>Cabalgatas Guiadas</strong>
                        <p class="detalle-servicio">Rutas por senderos naturales.</p>
                    </div>
                    <div class="item-servicio">
                        <div class="icono-servicio">🏊</div>
                        <strong>Piscinas con Vista</strong>
                        <p class="detalle-servicio">Diseño infinito panorámico.</p>
                    </div>
                    <div class="item-servicio">
                        <div class="icono-servicio">⛺</div>
                        <strong>Zonas de Camping</strong>
                        <p class="detalle-servicio">Espacios seguros al aire libre.</p>
                    </div>
                </div>
            </div>
        </div>

        <div id="seccion-perfil" class="pestana-contenido" style="display: none;">
            <div class="bloque-seccion">
                <h3 class="titulo-actualizar">🔄 Actualizar Datos de Perfil</h3>
                
                <?php if (!empty($mensajeExito) && $pestanaActiva === 'perfil'): ?>
                    <div class="contenedor-mensaje-externo">
                        <div class="mensaje-exito">
                            <?php echo $mensajeExito; ?>
                        </div>
                    </div>
                <?php endif; ?>

                <?php if (!empty($mensajeError) && $pestanaActiva === 'perfil'): ?>
                    <div class="contenedor-mensaje-externo">
                        <div class="mensaje-error">
                            <?php echo $mensajeError; ?>
                        </div>
                    </div>
                <?php endif; ?>
                
                <form action="actualizar_datos.php" method="POST" class="form-perfil">
                    <div class="grupo-control">
                        <label>Número de Cédula (Fijo)</label>
                        <input type="text" value="<?php echo $cedulaUsuario; ?>" disabled>
                    </div>
                    <div class="grupo-control">
                        <label>Nombre Completo</label>
                        <input type="text" name="nombre" value="<?php echo htmlspecialchars($nombreCompleto); ?>" required>
                    </div>
                    <div class="grupo-control">
                        <label>Correo Electrónico</label>
                        <input type="email" name="correo" value="<?php echo htmlspecialchars($correoUsuario); ?>" required>
                    </div>
                    <button type="submit" class="btn-guardar">Guardar Cambios</button>
                </form>
            </div>
        </div>

        <div id="seccion-seguridad" class="pestana-contenido" style="display: none;">
            <div class="bloque-seccion seccion-seguridad-tarjeta">
                <h3 class="titulo-seguridad">🔑 Cambiar Contraseña de Acceso</h3>
                
                <?php if (!empty($mensajeExito) && $pestanaActiva === 'seguridad'): ?>
                    <div class="contenedor-mensaje-externo">
                        <div class="mensaje-exito">
                            <?php echo $mensajeExito; ?>
                        </div>
                    </div>
                <?php endif; ?>

                <?php if (!empty($mensajeError) && $pestanaActiva === 'seguridad'): ?>
                    <div class="contenedor-mensaje-externo">
                        <div class="mensaje-error">
                            <?php echo $mensajeError; ?>
                        </div>
                    </div>
                <?php endif; ?>
                
                <form action="cambiar_password.php" method="POST" id="form-password" class="form-perfil">
                    <div class="grupo-control">
                        <label>Contraseña Anterior / Actual</label>
                        <input type="password" name="clave_actual" id="clave_actual" required placeholder="Escribe tu contraseña actual">
                    </div>
                    <div class="grupo-control">
                        <label>Nueva Contraseña</label>
                        <input type="password" name="nueva_clave" id="nueva_clave" required placeholder="Mínimo 8 caracteres">
                        <span id="error-largo"></span>
                    </div>
                    <div class="grupo-control">
                        <label>Confirmar Nueva Contraseña</label>
                        <input type="password" name="verificar_nueva" id="verificar_nueva" required placeholder="Repite exactamente tu nueva clave">
                        <span id="error-match"></span>
                    </div>
                    <button type="submit" id="btn-cambiar-pass" class="btn-guardar btn-modificar-clave">Modificar Clave</button>
                </form>
            </div>
        </div>

    </div>

    <script>
    // Control de pestañas
    function cambiarPestana(nombrePestana) {
        document.querySelectorAll('.pestana-contenido').forEach(sec => sec.style.display = 'none');
        document.querySelectorAll('.btn-pestana').forEach(btn => btn.classList.remove('activa'));

        document.getElementById('seccion-' + nombrePestana).style.display = 'block';
        const botonActivo = Array.from(document.querySelectorAll('.btn-pestana')).find(btn => btn.getAttribute('onclick').includes(nombrePestana));
        if (botonActivo) botonActivo.classList.add('activa');
    }

    // Forzar la pestaña activa dependiendo del tipo de proceso que se ejecutó
    cambiarPestana('<?php echo $pestanaActiva; ?>');

    // Validación interactiva de cambio de contraseña en vivo
    const nuevaClave = document.getElementById('nueva_clave');
    const verificarNueva = document.getElementById('verificar_nueva');
    const errorLargo = document.getElementById('error-largo');
    const errorMatch = document.getElementById('error-match');
    const btnCambiarPass = document.getElementById('btn-cambiar-pass');

    function validarClavesEnVivo() {
        let largoValido = true;
        let coincidenciaValida = true;

        // 1. EVALUAR LARGO (Para el primer campo)
        if (nuevaClave.value !== "" && nuevaClave.value.length < 8) {
            errorLargo.textContent = "⚠️ Requisito mínimo: La contraseña debe tener al menos 8 caracteres (llevas " + nuevaClave.value.length + ").";
            errorLargo.className = "mensaje-error";
            nuevaClave.className = "input-error";
            largoValido = false;
        } else {
            errorLargo.textContent = "";
            errorLargo.className = "";
            nuevaClave.className = nuevaClave.value !== "" ? "input-exito" : "";
            largoValido = nuevaClave.value !== "";
        }

        // 2. EVALUAR COINCIDENCIA (Para el segundo campo)
        if (verificarNueva.value === "") {
            errorMatch.textContent = "";
            errorMatch.className = "";
            verificarNueva.className = "";
            coincidenciaValida = false;
        } else if (nuevaClave.value !== verificarNueva.value) {
            errorMatch.textContent = "⚠️ Las contraseñas nuevas no coinciden.";
            errorMatch.className = "mensaje-error";
            verificarNueva.className = "input-error";
            coincidenciaValida = false;
        } else {
            errorMatch.textContent = "✓ Las contraseñas coinciden perfectamente.";
            errorMatch.className = "mensaje-exito";
            verificarNueva.className = "input-exito";
            coincidenciaValida = true;
        }

        // El botón solo se activa si pasa ambos filtros obligatorios
        btnCambiarPass.disabled = !(largoValido && coincidenciaValida);
    }

    // Escuchar los eventos de escritura en tiempo real
    nuevaClave.addEventListener('input', validarClavesEnVivo);
    verificarNueva.addEventListener('input', validarClavesEnVivo);
    </script>
</body>
</html>