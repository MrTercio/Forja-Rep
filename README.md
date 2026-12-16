# GYMVERSE

Aplicación web de entrenamiento y progreso personal desarrollada con Laravel 12, Blade y MySQL.

## Requisitos

- PHP 8.2 o superior con las extensiones habituales de Laravel, incluidas `pdo_mysql`, `mbstring`, `openssl` y `zip`. En XAMPP, activa `extension=zip` en `C:\xampp\php\php.ini` si Composer informa de que no puede descargar archivos ZIP.
- Composer 2.
- MySQL incluido en XAMPP.

## Instalación local

1. Inicia Apache y MySQL desde el panel de XAMPP.
2. Abre phpMyAdmin y crea una base de datos llamada `gymverse` con cotejamiento `utf8mb4_unicode_ci`.
3. En una terminal, entra en esta carpeta y ejecuta:

   ```bash
   composer install
   php artisan key:generate
   php artisan migrate --seed
   php artisan serve
   ```

4. Abre `http://127.0.0.1:8000`.

La configuración local de XAMPP usa `root` sin contraseña. Si tu instalación tiene otros datos, cambia `DB_USERNAME` y `DB_PASSWORD` en `.env`.

## Funcionalidades actuales

- Registro, inicio y cierre de sesión con contraseñas almacenadas mediante hash.
- Recuperación de contraseña mediante enlace. En local, `MAIL_MAILER=log` escribe el enlace en `storage/logs/laravel.log`; para enviarlo por correo hay que configurar SMTP.
- Perfil con país, experiencia y nivel.
- Rankings globales y nacionales.
- Catálogo inicial de ejercicios y rutinas de ejemplo; administración del catálogo reservada al rol `admin`.
- Creación, modificación y eliminación de rutinas propias.
- Registro de entrenamientos completados e historial. Los entrenamientos se registran manualmente.
- XP asignada en el servidor: 30 puntos más 10 por ejercicio, con un máximo de 100 por sesión y cinco sesiones registradas al día.
- Niveles: Principiante (0 XP), Bronce (500), Plata (1.500), Oro (3.500) y Diamante (7.000).

## Tecnología

- Backend: Laravel 12 y PHP.
- Interfaz: Blade, HTML y CSS responsive.
- Base de datos: MySQL.
- Administración local de datos: phpMyAdmin.
Para habilitar el panel de administración en una cuenta propia, regístrala y cambia su columna `role` a `admin` desde phpMyAdmin. Las altas normales se crean con el rol `user`.
