# 4.5. Despliegue

## Requisitos de instalación

Para ejecutar Forja Rep en local se necesita PHP 8.2 o superior compatible con Laravel 12, Composer 2 y un servidor MySQL o compatible. En Windows se utilizó XAMPP para disponer de PHP, el servidor de base de datos y phpMyAdmin. PHP debe tener habilitadas las extensiones habituales de Laravel, entre ellas PDO MySQL, OpenSSL, Mbstring y Fileinfo. La documentación de Apache Friends (s. f.) permite localizar XAMPP y la de Composer (s. f.) explica la instalación de dependencias a partir del archivo de bloqueo.

Las pruebas con SQLite requieren además PDO SQLite. El proyecto sirve sus estilos desde `public/css`, por lo que la ejecución descrita no necesita iniciar Vite.

## Instalación y ejecución local

1. Instalar PHP y Composer y comprobar `php -v` y `composer --version`. Iniciar el servicio de base de datos desde XAMPP. Apache es necesario si se utiliza phpMyAdmin incluido en XAMPP.
2. Clonar el repositorio y entrar en su carpeta. También se puede descargar el código desde GitHub y abrir una terminal en la carpeta descomprimida.

```
git clone https://github.com/MrTercio/Forja-Rep.git
cd Forja-Rep
composer install
```

3. Crear una base de datos vacía llamada `gymverse` en phpMyAdmin. Copiar `.env.example` a `.env` y ajustar la conexión si el servidor utiliza otros datos. El nombre de la base se conserva para mantener la compatibilidad con las instalaciones existentes.

```powershell
Copy-Item .env.example .env
```

```dotenv
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=gymverse
```

4. Completar `DB_USERNAME` y `DB_PASSWORD` en `.env` con los datos propios. Generar la clave de la aplicación y crear las tablas y los datos iniciales en la base vacía.

```
php artisan key:generate
php artisan migrate --seed
php artisan serve
```

5. Abrir http://127.0.0.1:8000. Mantener la terminal abierta durante el uso y detener el servidor con Ctrl+C. Para repetir el arranque habitual basta con iniciar la base de datos y ejecutar `php artisan serve`.

El envío real de recuperación requiere configurar un proveedor de correo. La aplicación comprueba la configuración antes de solicitar el enlace. El modo `log` de Laravel no envía mensajes y Forja Rep no habilita el envío con ese transporte. Las rutas de recuperación siguen los servicios de contraseñas de Laravel (s. f.-c).

## Distribución y despliegue

La distribución es una aplicación web accesible desde un navegador. El código se aloja en GitHub y el proyecto incluye `vercel.json` y `api/index.php` para ejecutar PHP en Vercel. El sitio se configuró con una base de datos TiDB Cloud compatible con el protocolo MySQL. Deben comprobarse las diferencias de compatibilidad y la conexión TLS según las instrucciones de PingCAP (s. f.-a, s. f.-b).

En Vercel se configuran `APP_KEY`, `APP_URL`, `DB_CONNECTION`, `DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USERNAME` y `DB_PASSWORD`. Si se utiliza Resend para la recuperación, también se configuran `MAIL_MAILER`, `RESEND_API_KEY`, `MAIL_FROM_ADDRESS` y `MAIL_FROM_NAME`. El remitente debe estar autorizado en Resend (Resend, s. f.). Los valores privados se guardan en la configuración del servicio y se excluyen del repositorio.

Las migraciones se ejecutan contra la base remota desde un entorno autorizado. Antes de ejecutar `php artisan migrate --env=vercel --seed --force`, se debe comprobar que `.env.vercel` apunta a la base prevista y que se dispone de una copia de seguridad si contiene datos. El sembrado actualiza las plantillas iniciales. En una base que ya está en uso, revisar los cambios antes de ejecutar el sembrado de nuevo.

La dirección configurada para el despliegue es https://gymverse-two.vercel.app. El nombre de un repositorio y el dominio del proyecto de Vercel se administran por separado. Tras cambiar el nombre en GitHub conviene comprobar en Vercel la integración Git y la rama de producción. GitHub redirige normalmente las referencias del repositorio renombrado y recomienda actualizar la URL remota local (GitHub, s. f.). Vercel puede desplegar los cambios enviados a la rama vinculada (Vercel, s. f.). El dominio se puede conservar mientras no se cambie en Vercel.

# Papel del técnico y organización

El proyecto se realizó de forma individual con autorización de la docente. El autor asumió la planificación, el análisis de requisitos, el diseño de datos e interfaz, la programación, las pruebas, el despliegue y la documentación. Para la autenticación y las pruebas se consultaron los servicios descritos por Laravel (s. f.-a, s. f.-d). La decisión de trabajar individualmente exigió organizar cada fase y revisar su integración con las anteriores.

Las decisiones sobre la arquitectura y el alcance se tomaron durante el desarrollo. Se priorizaron el registro de cuentas, las rutinas, el seguimiento de sesiones y los rankings. Las dudas sobre el entorno y los errores se contrastaron con documentación técnica y herramientas de asistencia. La revisión de los resultados y la adaptación al proyecto quedaron a cargo del autor.

Estas actividades se relacionan con el perfil del técnico superior en Desarrollo de Aplicaciones Multiplataforma, que comprende el desarrollo, la adaptación y el mantenimiento de aplicaciones y la elaboración de documentación técnica. En este proyecto se aplicaron esas tareas al ámbito web mediante controladores, modelos, vistas, migraciones y pruebas. El perfil profesional de referencia figura en el Real Decreto 450/2010 (2010), actualizado posteriormente por el Real Decreto 405/2023 (2023).

# Conclusiones

## Grado de consecución de los objetivos

El objetivo general fue desarrollar una aplicación web para organizar rutinas de entrenamiento y consultar el progreso registrado. Se alcanzó en el alcance descrito mediante la aplicación, su base de datos y los flujos principales verificados en las pruebas.

| Objetivo específico | Grado | Evidencia |
|---|---|---|
| Desarrollar el registro y la autenticación | Alcanzado | Registro, acceso y cierre de sesión comprobados. La entrega real del correo de recuperación requiere verificar el servicio externo. |
| Permitir crear y consultar rutinas | Alcanzado | Consulta de plantillas y creación, edición y eliminación de rutinas propias. |
| Registrar sesiones y asignar experiencia | Alcanzado | Registro manual, historial y cálculo de XP en el servidor. |
| Mostrar clasificaciones globales y nacionales | Alcanzado | Listados ordenados por experiencia y filtro por país. |
| Gestionar el catálogo con un rol de administrador | Alcanzado | Acceso restringido y operaciones de gestión del catálogo. |

Las pruebas funcionales se ejecutaron en un entorno aislado con SQLite en memoria. La compatibilidad completa con TiDB y la entrega de mensajes reales requieren comprobaciones específicas en el entorno de producción.

## Dificultades y aprendizajes

- **Conexión a la base de datos.** Al principio, Laravel no podía conectar con el servicio local. Se revisaron el estado de MySQL, el puerto y las variables de `.env`. Se aprendió a distinguir los fallos de conexión de los errores de migración.
- **Relaciones entre rutinas y ejercicios.** Una consulta buscaba una tabla intermedia con un nombre distinto al de la migración. Se definió explícitamente `routine_exercise` en la relación. La documentación de Eloquent explica cómo indicar la tabla intermedia (Laravel, s. f.-b) y una respuesta de la comunidad ilustra este problema de nombres (patricus, 2016).
- **Rutinas de casa y gimnasio.** Las plantillas mostraban el mismo material en ambas categorías. Se separaron las rutinas y sus ejercicios según el equipamiento y se ajustó el filtro por lugar. Se aprendió a revisar conjuntamente los datos iniciales y la consulta.
- **Recuperación de contraseña.** Las cuentas locales y las de TiDB pertenecen a bases diferentes. Además, el correo necesita un proveedor configurado y un remitente autorizado. Se normalizaron las direcciones, se unificó la respuesta para evitar revelar cuentas existentes y se añadió la integración con Resend. Una consulta de la comunidad recoge un problema similar de entrega (Vin, 2024). Las pruebas simularon la notificación y queda pendiente comprobar la entrega real.
- **Despliegue.** El sistema de archivos de Vercel exige guardar los archivos temporales en una ubicación escribible. Se ajustó el punto de entrada y se separó la configuración de producción mediante variables de entorno. Una pregunta de la comunidad describe dificultades con el sistema de archivos en Vercel (Patel, 2024). Se aprendió a revisar los registros de ejecución y a proteger las credenciales.

# Innovación y prospectiva

Hevy ofrece planificación y seguimiento de entrenamientos (Hevy, s. f.), Strong se centra en el registro de ejercicios (Strong, s. f.) y Fitbod describe entrenamientos adaptados al material disponible (Fitbod, s. f.). Forja Rep combina rutinas diferenciadas por lugar de entrenamiento, registro de sesiones y una clasificación nacional y global basada en puntos de experiencia. Los niveles permiten visualizar la evolución dentro de la propia aplicación. La propuesta se dirige al seguimiento sencillo de entrenamientos y a la motivación mediante objetivos de progreso.

Como evolución se podría filtrar automáticamente el catálogo según el material al crear una rutina, incorporar estadísticas por ejercicio y añadir una revisión más detallada de cada sesión. También sería útil ampliar las pruebas sobre TiDB, supervisar la entrega del correo y mejorar la accesibilidad con evaluaciones de uso. Estas ampliaciones quedan propuestas para una versión futura.

# Bibliografía

Las referencias siguientes reúnen documentación técnica, normativa y recursos de consulta. Los materiales de la comunidad se localizaron para contrastar la implementación durante la revisión de la documentación. Los vídeos de JLuis Codea (2025), Joshua Uyi (2025) y WEBTD (2022) ofrecen ejemplos complementarios de autenticación, despliegue y relaciones con migraciones.

Apache Friends. (s. f.). *XAMPP installers and downloads*. https://www.apachefriends.org/

Composer. (s. f.). *Basic usage*. https://getcomposer.org/doc/01-basic-usage.md

Fitbod. (s. f.). *FAQs*. https://fitbod.me/faqs/

GitHub. (s. f.). *Renaming a repository*. https://docs.github.com/en/repositories/creating-and-managing-repositories/renaming-a-repository

Hevy. (s. f.). *Workout tracker app and gym log*. https://www.hevyapp.com/

JLuis Codea. (2025, 25 de abril). *Basic login in Laravel 12 without external packages* [Vídeo]. YouTube. https://www.youtube.com/watch?v=05U4MyD_PYQ

Joshua Uyi. (2025, 5 de noviembre). *How to deploy full-stack Laravel app to Vercel | Complete deployment guide* [Vídeo]. YouTube. https://www.youtube.com/watch?v=ONTDijxuTHc

Laravel. (s. f.-a). *Authentication*. https://laravel.com/php/docs/12.x/authentication

Laravel. (s. f.-b). *Eloquent: Relationships*. https://laravel.com/php/docs/12.x/eloquent-relationships

Laravel. (s. f.-c). *Resetting passwords*. https://laravel.com/php/docs/12.x/passwords

Laravel. (s. f.-d). *Testing: Getting started*. https://laravel.com/php/docs/12.x/testing

patricus. (2016, 20 de enero). Respuesta a *Naming tables in many to many relationships Laravel* [Respuesta a una pregunta]. Stack Overflow. https://stackoverflow.com/questions/34897444/naming-tables-in-many-to-many-relationships-laravel/34897727

Patel, V. (2024, 28 de enero). *Facing issue while deploying Laravel project on Vercel (ready only file system)* [Pregunta]. Stack Overflow. https://stackoverflow.com/questions/77894089/facing-issue-while-deploying-laravel-project-on-vercel-ready-only-file-system

PingCAP. (s. f.-a). *MySQL compatibility*. https://docs.pingcap.com/tidb/stable/mysql-compatibility/

PingCAP. (s. f.-b). *TLS connections to TiDB Cloud Starter or Essential*. https://docs.pingcap.com/tidbcloud/secure-connections-to-serverless-clusters/

Real Decreto 450/2010, de 16 de abril, por el que se establece el título de Técnico Superior en Desarrollo de Aplicaciones Multiplataforma y se fijan sus enseñanzas mínimas. (2010). *Boletín Oficial del Estado*. https://www.boe.es/buscar/act.php?id=BOE-A-2010-8067

Real Decreto 405/2023, de 29 de mayo, por el que se actualizan los títulos de Técnico Superior en Desarrollo de Aplicaciones Multiplataforma y de Técnico Superior en Desarrollo de Aplicaciones Web. (2023). *Boletín Oficial del Estado*. https://www.boe.es/eli/es/rd/2023/05/29/405

Resend. (s. f.). *Send emails with Laravel*. https://resend.com/laravel

Strong. (s. f.). *Strong: Workout tracker and gym log*. https://www.strong.app/

Vercel. (s. f.). *Deploying GitHub projects with Vercel*. https://vercel.com/docs/git/vercel-for-github

Vin. (2024, 31 de julio). *Laravel 11 and Mailtrap* [Pregunta]. Stack Overflow. https://stackoverflow.com/questions/78816659/laravel-11-and-mailtrap

WEBTD. (2022, 9 de agosto). *Laravel relationships | Eloquent relationships – Migraciones en Laravel* [Vídeo]. YouTube. https://www.youtube.com/watch?v=97YFuqNMHxk

# Anexo A. Manual de usuario

## Acceder a la aplicación

Abre la dirección de Forja Rep en un navegador. La página inicial permite consultar las secciones públicas de rutinas y rankings. Para guardar el progreso necesitas crear una cuenta.

## Crear una cuenta e iniciar sesión

1. Selecciona **Crear cuenta**.
2. Introduce el nombre público, el correo, el país y una contraseña de al menos ocho caracteres. Repite la contraseña y confirma el formulario.
3. Para volver a acceder, selecciona **Iniciar sesión** e introduce el correo y la contraseña. Usa **Cerrar sesión** al terminar, especialmente en un equipo compartido.

## Consultar y crear rutinas

En **Rutinas**, selecciona casa o gimnasio para filtrar las plantillas según el lugar. Abre una rutina para ver sus ejercicios, series, repeticiones y descansos. Con una cuenta iniciada, selecciona la opción para crear una rutina, completa sus datos y elige los ejercicios. Puedes decidir si será pública. Las rutinas propias se pueden editar o eliminar desde su detalle.

## Registrar un entrenamiento

Abre una rutina, indica la duración en minutos y añade notas si lo deseas. Al seleccionar **Marcar como completada**, se guarda la sesión y se suman los puntos de experiencia. El registro es manual. La aplicación admite hasta cinco sesiones al día por cuenta.

## Consultar el progreso y los rankings

En **Mi progreso** se muestran el nivel, la experiencia y las posiciones. En **Historial** se consultan las sesiones guardadas. En **Rankings**, cambia entre la clasificación global y la nacional. En esta última se puede seleccionar el país.

Los niveles son Principiante desde 0 XP, Bronce desde 500, Plata desde 1.500, Oro desde 3.500 y Diamante desde 7.000. Cada sesión concede 30 XP más 10 por ejercicio, con un máximo de 100 XP.

## Recuperar la contraseña

En la pantalla de inicio de sesión, abre la opción de recuperación e introduce el correo de la cuenta. Si el servicio de correo está configurado y la cuenta existe, recibirás un enlace. Abre el mensaje y sigue las indicaciones para establecer una contraseña nueva. Revisa la carpeta de correo no deseado. Si el servicio no está disponible, la aplicación mostrará un aviso.

## Administración

Las cuentas con rol de administrador pueden acceder a **Administración** y gestionar los ejercicios del catálogo. Para evitar errores en las rutinas, la aplicación protege los ejercicios que ya están vinculados a ellas.

# Anexo B. Repositorio y código fuente

El repositorio está disponible en https://github.com/MrTercio/Forja-Rep. El archivo `README.md` contiene los requisitos, los pasos de instalación y la configuración del despliegue. No se dispone de un vídeo propio de demostración enlazado.

- `app/Http/Controllers`: procesa las peticiones y coordina las operaciones.
- `app/Models` y `app/Support`: representan los datos y agrupan reglas auxiliares.
- `resources/views`: contiene las pantallas Blade.
- `routes/web.php`: define las rutas web y sus controles de acceso.
- `database/migrations` y `database/seeders`: crean la estructura y los datos iniciales.
- `public/css`: contiene los estilos de la interfaz.
- `api/index.php` y `vercel.json`: preparan la ejecución en Vercel.
- `tests`: reúne las pruebas automatizadas.

La instalación local se realiza siguiendo el README o el apartado 4.5 de esta memoria. Las credenciales y los archivos `.env` se configuran fuera del repositorio.

# Anexo C. Declaración de uso de inteligencia artificial

Se utilizaron herramientas de inteligencia artificial como apoyo durante el proyecto. El autor revisó las propuestas, integró los cambios y comprobó el funcionamiento en el contexto de la aplicación.

- **ChatGPT y Codex.** Apoyo en el despliegue, la subida de archivos, la resolución de errores y la creación de código.
- **Claude.** Apoyo en la refactorización del código y en el contraste y corrección de propuestas de ChatGPT.
- **Gemini.** Apoyo en el planteamiento visual y el diseño de la aplicación.
