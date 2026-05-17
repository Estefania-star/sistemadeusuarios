<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
$_SESSION['captcha_code'] = substr(str_shuffle("ABCDEFGHJKLMNPQRSTUVWXYZ23456789"), 0, 5);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registro - Hacienda El Legado</title>
    <link rel="stylesheet" href="estilos.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
</head>
<body>

    <div class="contenedor-bienvenida">
        
        <div class="seccion-formulario">
            <h3 class="titulo-registro">📝 Registrarse</h3>
            <p class="descripcion-form">Crea tu cuenta de huésped para acceder a los beneficios del club.</p>
            
            <form action="guardar_usuario.php" method="POST" id="form-registro" class="formulario-flex">
                
                <div class="grupo">
                    <label class="etiqueta-formulario">Cédula de Identidad</label>
                    <input type="text" name="cedula" id="cedula" maxlength="10" required placeholder="Ej: 245096074" class="entrada-formulario">
                    <span id="mensaje-cedula" class="mensaje-error-dinamico"></span>
                </div>

                <div class="grupo">
                    <label class="etiqueta-formulario">Nombre Completo</label>
                    <input type="text" name="nombre" id="nombre" required placeholder="Tu nombre y apellido" class="entrada-formulario">
                </div>

                <div class="grupo">
                    <label class="etiqueta-formulario">Correo Electrónico</label>
                    <input type="email" name="correo" id="correo" required placeholder="correo@ejemplo.com" class="entrada-formulario">
                    <span id="mensaje-correo" class="mensaje-error-dinamico"></span>
                </div>
                
                <div class="grupo">
                    <label class="etiqueta-formulario">Contraseña</label>
                    <input type="password" name="clave" id="clave" required placeholder="Crea una contraseña" class="entrada-formulario">
                    <span id="mensaje-longitud" class="mensaje-error-dinamico m-top-5"></span>
                </div>

                <div class="grupo">
                    <label class="etiqueta-formulario">Verificar Contraseña</label>
                    <input type="password" name="clave_verificar" id="clave_verificar" required placeholder="Repite tu contraseña" class="entrada-formulario">
                    <span id="mensaje-error" class="mensaje-error-dinamico m-top-5"></span>
                </div>

                <div class="contenedor-captcha">
                    <div class="bloque-codigo-captcha">
                        <?php echo $_SESSION['captcha_code']; ?>
                    </div>
                    <label class="subetiqueta-captcha">Ingrese el código mostrado arriba:</label>
                    <input type="text" name="captcha_usuario" id="captcha_input" required placeholder="Escribe el código" class="entrada-captcha">
                </div>
                
                <button type="submit" id="btn-registrar" class="boton-enviar-registro">
                    Crear Cuenta
                </button>
            </form>

            <hr class="linea-separadora">
            <div class="navegacion-inferior">
                <a href="index.php" class="enlace-login">¿Ya tienes cuenta? Inicia sesión aquí</a>
            </div>
        </div>

        <div class="seccion-info">
            <h4 class="titulo-asistente">🔒 Asistente de Registro</h4>
            <p id="instruccion-general" class="texto-guia-general">Selecciona o haz clic en cualquier campo del formulario de la izquierda para ver sus políticas de validación obligatorias.</p>
            
            <div id="panel-requisitos" class="contenedor-alertas-dinamicas">
                
                <div id="req-cedula" class="caja-requisito borde-azul">
                    <strong>🪪 Regla de Cédula:</strong> Debe contener exactamente 10 números de identidad. No se permiten letras ni caracteres especiales.
                </div>
                
                <div id="req-nombre" class="caja-requisito borde-azul">
                    <strong>👤 Regla de Nombre:</strong> Introduce tu nombre y apellido reales para el registro del sistema de huéspedes de la Hacienda.
                </div>

                <div id="req-correo" class="caja-requisito borde-azul">
                    <div id="correo-guia-normal">
                        <strong>📧 Regla de Correo:</strong> Debe incluir una estructura de correo electrónico real. Ejemplo requerido: <code class="resaltado-correo">usuario@gmail.com</code>
                    </div>
                    <div id="correo-duplicado-alerta" class="alerta-roja-texto">
                        <strong class="f-size-14">⚠️ Error de Duplicación:</strong><br>
                        <span class="f-weight-600">Este correo electrónico ya está registrado en el sistema.</span> Por favor, usa una cuenta diferente o inicia sesión.
                    </div>
                </div>

                <div id="req-clave" class="caja-requisito borde-rojo f-size-12 d-flex-col gap-5">
                    <strong class="color-rojo-texto">🔑 Parámetros de Seguridad de Clave:</strong>
                    <span>• Mínimo 8 caracteres de longitud.</span>
                    <span>• Al menos 2 letras y 1 mayúscula.</span>
                    <span>• Al menos 1 número.</span>
                </div>

                <div id="req-verificar" class="caja-requisito borde-verde color-verde-texto">
                    <strong>✓ Confirmación:</strong> Vuelve a escribir tu clave de forma idéntica para validar que no haya errores de digitación.
                </div>

                <div id="req-captcha" class="caja-requisito borde-naranja">
                    <strong>🤖 Filtro de Seguridad:</strong> Escribe las 5 letras de la caja de arriba en mayúsculas para comprobar que eres un usuario humano.
                </div>

            </div>
        </div>

    </div>

    <script>
    const inputs = {
        'cedula': { field: document.getElementById('cedula'), req: document.getElementById('req-cedula') },
        'nombre': { field: document.getElementById('nombre'), req: document.getElementById('req-nombre') },
        'correo': { field: document.getElementById('correo'), req: document.getElementById('req-correo') },
        'clave': { field: document.getElementById('clave'), req: document.getElementById('req-clave') },
        'clave_verificar': { field: document.getElementById('clave_verificar'), req: document.getElementById('req-verificar') },
        'captcha_input': { field: document.getElementById('captcha_input'), req: document.getElementById('req-captcha') }
    };

    const instruccionGeneral = document.getElementById('instruccion-general');
    const panelRequisitos = document.getElementById('panel-requisitos');
    let correoExisteEnBD = false; 

    Object.keys(inputs).forEach(key => {
        const item = inputs[key];
        
        item.field.addEventListener('focus', () => {
            instruccionGeneral.style.display = 'none';
            panelRequisitos.style.display = 'flex';
            Object.keys(inputs).forEach(k => inputs[k].req.style.display = 'none');
            if(item.req.id === 'req-clave') {
                item.req.style.display = 'flex';
            } else {
                item.req.style.display = 'block';
            }
        });

        item.field.addEventListener('blur', () => {
            setTimeout(() => {
                const algunoActivo = Object.values(inputs).some(i => document.activeElement === i.field);
                if (!algunoActivo) {
                    panelRequisitos.style.display = 'none';
                    instruccionGeneral.style.display = 'block';
                }
            }, 200);
        });
    });

    const mensajeCedula = document.getElementById('mensaje-cedula');
    const mensajeCorreo = document.getElementById('mensaje-correo');
    const mensajeLongitud = document.getElementById('mensaje-longitud');
    const mensajeError = document.getElementById('mensaje-error');
    const botonRegistrar = document.getElementById('btn-registrar');
    
    const guiaNormalCorreo = document.getElementById('correo-guia-normal');
    const alertaDuplicadoCorreo = document.getElementById('correo-duplicado-alerta');
    const reqCorreoBox = document.getElementById('req-correo');

    function validarFormularioCompleto() {
        let esValido = true;

        inputs.cedula.field.value = inputs.cedula.field.value.replace(/\D/g, ''); 
        let lenCedula = inputs.cedula.field.value.length;
        if (lenCedula > 0 && lenCedula < 10) {
            mensajeCedula.textContent = "⚠️ El número mínimo de dígitos para la cédula son 10 (Llevas " + lenCedula + ").";
            mensajeCedula.className = "mensaje-error-dinamico estado-error-texto";
            inputs.cedula.field.className = "entrada-formulario estado-error-borde";
            esValido = false;
        } else if (lenCedula === 10) {
            mensajeCedula.textContent = "✓ Cédula con longitud correcta.";
            mensajeCedula.className = "mensaje-error-dinamico estado-exito-texto";
            inputs.cedula.field.className = "entrada-formulario estado-exito-borde";
        } else {
            mensajeCedula.textContent = "";
            inputs.cedula.field.className = "entrada-formulario";
        }

        const regexCorreo = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        let valCorreo = inputs.correo.field.value;
        if (valCorreo.length > 0) {
            if (!regexCorreo.test(valCorreo)) {
                mensajeCorreo.textContent = "⚠️ Estructura inválida. Usa el formato usuario@gmail.com";
                mensajeCorreo.className = "mensaje-error-dinamico estado-error-texto";
                inputs.correo.field.className = "entrada-formulario estado-error-borde";
                esValido = false;
            } else if (correoExisteEnBD) {
                mensajeCorreo.textContent = "⚠️ Este correo ya está en uso.";
                mensajeCorreo.className = "mensaje-error-dinamico estado-error-texto";
                inputs.correo.field.className = "entrada-formulario estado-error-borde";
                esValido = false;
            } else {
                mensajeCorreo.textContent = "✓ Correo disponible y válido.";
                mensajeCorreo.className = "mensaje-error-dinamico estado-exito-texto";
                inputs.correo.field.className = "entrada-formulario estado-exito-borde";
            }
        } else {
            mensajeCorreo.textContent = "";
            inputs.correo.field.className = "entrada-formulario";
        }

        let lenClave = inputs.clave.field.value.length;
        if (lenClave > 0 && lenClave < 8) {
            mensajeLongitud.textContent = "⚠️ La contraseña debe tener un mínimo de 8 caracteres.";
            mensajeLongitud.className = "mensaje-error-dinamico m-top-5 estado-error-texto";
            inputs.clave.field.className = "entrada-formulario estado-error-borde";
            esValido = false;
        } else if (lenClave >= 8) {
            mensajeLongitud.textContent = "✓ Longitud correcta.";
            mensajeLongitud.className = "mensaje-error-dinamico m-top-5 estado-exito-texto";
            inputs.clave.field.className = "entrada-formulario estado-exito-borde";
        } else {
            mensajeLongitud.textContent = "";
            inputs.clave.field.className = "entrada-formulario";
        }

        if (inputs.clave_verificar.field.value === "") {
            mensajeError.textContent = "";
            inputs.clave_verificar.field.className = "entrada-formulario";
        } else if (inputs.clave.field.value !== inputs.clave_verificar.field.value) {
            mensajeError.textContent = "⚠️ Las contraseñas no coinciden.";
            mensajeError.className = "mensaje-error-dinamico m-top-5 estado-error-texto";
            inputs.clave_verificar.field.className = "entrada-formulario estado-error-borde";
            esValido = false;
        } else {
            mensajeError.textContent = "✓ Las contraseñas coinciden.";
            mensajeError.className = "mensaje-error-dinamico m-top-5 estado-exito-texto";
            inputs.clave_verificar.field.className = "entrada-formulario estado-exito-borde";
        }

        if (esValido && lenCedula === 10 && regexCorreo.test(valCorreo) && !correoExisteEnBD && lenClave >= 8 && inputs.clave.field.value === inputs.clave_verificar.field.value) {
            botonRegistrar.disabled = false;
            botonRegistrar.className = "boton-enviar-registro boton-activo";
        } else {
            botonRegistrar.disabled = true;
            botonRegistrar.className = "boton-enviar-registro boton-desactivado";
        }
    }

    inputs.correo.field.addEventListener('input', () => {
        let correoTexto = inputs.correo.field.value;
        const regexCorreo = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

        if (regexCorreo.test(correoTexto)) {
            let xhr = new XMLHttpRequest();
            xhr.open("POST", "verificar_correo.php", true);
            xhr.setRequestHeader("Content-Type", "application/x-www-form-urlencoded");
            
            xhr.onreadystatechange = function() {
                if (xhr.readyState === 4 && xhr.status === 200) {
                    if (xhr.responseText.trim() === "existe") {
                        correoExisteEnBD = true;
                        guiaNormalCorreo.style.display = "none";
                        alertaDuplicadoCorreo.style.display = "block";
                        reqCorreoBox.className = "caja-requisito borde-rojo";
                    } else {
                        correoExisteEnBD = false;
                        guiaNormalCorreo.style.display = "block";
                        alertaDuplicadoCorreo.style.display = "none";
                        reqCorreoBox.className = "caja-requisito borde-azul";
                    }
                    validarFormularioCompleto();
                }
            };
            xhr.send("correo=" + encodeURIComponent(correoTexto));
        } else {
            correoExisteEnBD = false;
            guiaNormalCorreo.style.display = "block";
            alertaDuplicadoCorreo.style.display = "none";
            reqCorreoBox.className = "caja-requisito borde-azul";
            validarFormularioCompleto();
        }
    });

    inputs.cedula.field.addEventListener('input', validarFormularioCompleto);
    inputs.clave.field.addEventListener('input', validarFormularioCompleto);
    inputs.clave_verificar.field.addEventListener('input', validarFormularioCompleto);
    </script>

</body>
</html>