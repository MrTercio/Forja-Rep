# Forja Rep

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

## Despliegue en Vercel

El proyecto incluye un punto de entrada PHP en `api/index.php` y la configuración `vercel.json`. En Vercel, importa el repositorio y selecciona el preset **Other** con el directorio raíz `./`.

La aplicación necesita una base de datos remota compatible con MySQL y una conexión TLS. El MySQL de XAMPP solo está disponible en el equipo local. TiDB Cloud Starter ofrece una cuota gratuita con protocolo MySQL, aunque tiene diferencias de compatibilidad que se deben comprobar al ejecutar las migraciones.

En **Settings > Environment Variables**, configura para Production `APP_KEY`, `APP_URL`, `DB_CONNECTION=mysql`, `DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USERNAME` y `DB_PASSWORD`. Genera una clave propia para producción con `php artisan key:generate --show` y guárdala solo en Vercel. No subas el archivo `.env` ni compartas las credenciales.

El punto de entrada busca un certificado CA del sistema para TLS. Si el proveedor requiere una CA específica, configura `MYSQL_ATTR_SSL_CA` con la ruta de un certificado accesible en el entorno de ejecución. Para habilitar el envío de enlaces de recuperación, configura un servicio SMTP y sus variables `MAIL_*` en Vercel. Sin SMTP, el correo se descarta mediante el transporte `array`.

Antes de usar la aplicación, ejecuta las migraciones en la base remota. Puedes crear un archivo local ignorado `.env.vercel` con las variables de esa base y ejecutar `php artisan migrate --env=vercel --seed --force` desde una máquina con acceso a ella. Revisa el host y la base seleccionados antes de ejecutar el comando. Los seeders actualizan las plantillas iniciales, por lo que conviene ejecutarlos una sola vez en una base nueva.

Tras desplegar, comprueba el registro, el inicio de sesión, las rutinas y los rankings. Las sesiones y la caché utilizan la base de datos. Las vistas compiladas se guardan en `/tmp` durante la ejecución de la función.


## Recuperación de contraseña en Vercel

Configura un servicio de correo real y la URL pública en las variables de entorno de producción de Vercel. El controlador no genera enlaces si el transporte es de registro o de pruebas.

Por ejemplo, con [SMTP de Resend](https://resend.com/docs/send-with-smtp):

- APP_URL = https://gymverse-two.vercel.app
- MAIL_MAILER = smtp
- MAIL_HOST = smtp.resend.com
- MAIL_PORT = 465
- MAIL_SCHEME = smtps
- MAIL_USERNAME = resend
- MAIL_PASSWORD = clave API de Resend, guardada como secreto en Vercel
- MAIL_FROM_ADDRESS = dirección de un dominio verificado en Resend
- MAIL_FROM_NAME = Forja Rep

El remitente onboarding@resend.dev solo sirve para pruebas dirigidas al correo de la cuenta de Resend. Para usuarios reales, verifica un dominio propio. Tras cambiar las variables, vuelve a desplegar en Vercel. Las cuentas locales y las de TiDB pertenecen a bases de datos distintas salvo que se configuren para compartirlas.
