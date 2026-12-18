# Forja Rep

Aplicación web para consultar y crear rutinas de entrenamiento, registrar sesiones y seguir el progreso mediante experiencia y clasificaciones.

## Funcionalidades

- Registro, inicio y cierre de sesión y recuperación de contraseña mediante enlace.
- Rutinas públicas y propias, con filtros para casa y gimnasio.
- Ejercicios con series, repeticiones y descansos.
- Historial de sesiones, experiencia y niveles.
- Rankings globales y nacionales.
- Gestión del catálogo para cuentas con rol de administrador.

## Requisitos

- PHP 8.2 o superior compatible con Laravel 12, con `pdo_mysql`, `mbstring`, `openssl` y `fileinfo`.
- Composer 2.
- MySQL o un servidor compatible. En Windows se puede utilizar XAMPP y phpMyAdmin.
- PDO SQLite para ejecutar las pruebas con la configuración de SQLite.

## Instalación local

Inicia el servidor de base de datos y crea una base vacía llamada `gymverse`. Apache es necesario si utilizas el phpMyAdmin de XAMPP. Desde una terminal, clona el proyecto y entra en su carpeta.

```powershell
git clone https://github.com/MrTercio/Forja-Rep.git
cd Forja-Rep
composer install
Copy-Item .env.example .env
```

Revisa `DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USERNAME` y `DB_PASSWORD` en `.env` con los datos de tu servidor. Después genera la clave, crea las tablas y carga las plantillas iniciales.

```powershell
php artisan key:generate
php artisan migrate --seed
php artisan serve
```

Abre http://127.0.0.1:8000. Mantén la terminal abierta y pulsa Ctrl+C para detener el servidor. El CSS se sirve desde `public/css` y este arranque no requiere Vite.

El nombre `gymverse` se conserva en la base de datos por compatibilidad. Si utilizas otro nombre, actualiza `DB_DATABASE` en `.env`. Nunca subas `.env`, contraseñas ni claves al repositorio.

## Pruebas

Con el entorno de pruebas configurado, ejecuta `php artisan test`. Utiliza una base exclusiva de pruebas, ya que las pruebas funcionales pueden recrear tablas. La configuración de pruebas admite SQLite en memoria con la extensión correspondiente.

## Despliegue en Vercel

El proyecto incluye `vercel.json` y `api/index.php`. Conecta el repositorio en Vercel y revisa que el directorio raíz sea `./` y la rama de producción sea `main`. El despliegue necesita un entorno PHP compatible y una base remota accesible mediante TLS, como TiDB Cloud.

Configura en Vercel `APP_KEY`, `APP_URL`, `DB_CONNECTION=mysql`, `DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USERNAME` y `DB_PASSWORD`. Si el proveedor requiere un certificado CA específico, configura `MYSQL_ATTR_SSL_CA` con una ruta accesible en el entorno de ejecución. Genera una clave propia de producción con `php artisan key:generate --show` y guárdala como secreto.

Para enviar enlaces de recuperación, configura `MAIL_MAILER=resend`, `RESEND_API_KEY`, `MAIL_FROM_ADDRESS` y `MAIL_FROM_NAME`. Utiliza un remitente autorizado en Resend. Con la configuración local de correo `log`, la aplicación muestra un aviso y no envía enlaces.

Antes de migrar una base remota, verifica el destino y realiza una copia de seguridad si contiene datos. En una base nueva se puede preparar un archivo privado `.env.vercel` y ejecutar `php artisan migrate --env=vercel --seed --force`. El sembrado actualiza las plantillas iniciales. Después comprueba el registro, las rutinas, las clasificaciones y la recuperación de contraseña.

El sitio configurado es https://gymverse-two.vercel.app. El nombre del repositorio y el dominio de Vercel se administran por separado. Tras cambiar el nombre del repositorio, revisa la integración Git y el último despliegue de Vercel.

## Estructura y documentación

- `app/` contiene los controladores, modelos y clases auxiliares.
- `resources/views/` contiene las vistas Blade.
- `routes/` contiene las rutas de la aplicación.
- `database/` contiene migraciones, fábricas y datos iniciales.
- `public/css/` contiene los estilos.
- `api/` y `vercel.json` contienen la configuración de entrada para Vercel.
- `tests/` contiene las pruebas automatizadas.
- [Manual de usuario](docs/manual-usuario.md)
- [Plan de pruebas](docs/plan-de-pruebas.md)
- [Bibliografía](docs/bibliografia.md)
- [Apartados finales de la memoria](docs/memoria-t5.md)
