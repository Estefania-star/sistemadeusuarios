# Sistema de Perfil de Usuario 👥

## 📝 Descripción Breve
Este es un sistema web básico para la gestión y administración de perfiles de usuario. Permite a los usuarios registrarse en la plataforma, iniciar sesión de forma segura, visualizar sus datos personales, actualizar su información y modificar su contraseña. Está desarrollado de forma modular enfocándose en la interacción con bases de datos relacionales y el manejo de sesiones activas.

---

## 🛠️ Requisitos del Sistema
Para ejecutar este proyecto de forma local, necesitas tener instalado un entorno de desarrollo con los siguientes componentes:

* **Servidor Web:** Apache (incluido en XAMPP)
* **Intérprete de Lenguaje:** PHP 8.x
* **Sistema Gestor de Base de Datos:** MySQL / MariaDB (incluido en XAMPP)
* **Estilos:** CSS3 (Diseño responsivo)

---

## 🚀 Pasos para Instalar y Probar Localmente

Sigue estas instrucciones para montar el proyecto en tu computadora:

### 1. Clonar o descargar el proyecto
Descarga este repositorio y asegúrate de colocar la carpeta del proyecto dentro del directorio raíz de tu servidor local:
* En Windows (XAMPP): `C:\xampp\htdocs\sistemadeperfildeusuario\`

### 2. Iniciar los servicios en XAMPP
Abre el **XAMPP Control Panel** e inicia los módulos de:
* **Apache** (botón Start)
* **MySQL** (botón Start)

### 3. Configurar la Base de Datos
1. Abre tu navegador web e ingresa a: `http://localhost/phpmyadmin/`
2. Crea una nueva base de datos (puedes nombrarla `sistemadeusuarios` o el nombre configurado en tu archivo `conexion.php`).
3. Importa o ejecuta el script SQL de las tablas correspondientes para el registro de usuarios (con campos como id, nombre, correo, password, etc.).

### 4. Probar la aplicación en el navegador
Una vez que los servicios estén activos y la base de datos conectada, abre una pestaña en tu navegador y accede a la siguiente URL para probar el funcionamiento del sistema:

👉 `http://localhost/sistemadeperfildeusuario/index.php` (o `login.php`)