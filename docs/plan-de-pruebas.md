# Plan de pruebas

## Entorno y procedimiento

La suite se ejecutó en una copia aislada con PHP 8.2.12, PHPUnit 11.5.58 y SQLite en memoria. Se utilizaron datos de prueba y notificaciones simuladas. Se adaptaron comprobaciones de permisos del entorno en las dependencias de esa copia.

Se compararon las respuestas y los cambios de datos con los resultados esperados. La ejecución terminó con 24 pruebas y 101 aserciones satisfactorias. Se incluyen 8 pruebas previas, 14 funcionales nuevas y 2 unitarias nuevas.

## Casos verificados

| ID | Caso | Resultado esperado | Resultado obtenido |
| --- | --- | --- | --- |
| P01 | Registro con correo en mayúsculas y duplicado | Normalizar el correo y rechazar la segunda cuenta. | Correcto. Se guardó en minúsculas y se rechazó el duplicado. |
| P02 | Recuperación con correo existente y desconocido | Mostrar la misma respuesta en ambos casos. | Correcto. La respuesta fue igual y solo se simuló una notificación. |
| P03 | Restablecimiento con enlace válido | Generar el enlace con la URL configurada y cambiar la contraseña. | Correcto. Se verificaron la URL, la nueva contraseña y la eliminación del token. |
| P04 | Correo sin configurar | Mostrar un error y evitar crear un token. | Correcto. Se registró el error de sesión y no se creó el token. |
| P05 | Resend sin clave y con clave de prueba | Detectar si está configurado el servicio. | Correcto. Se distinguieron ambos estados. |
| P06 | Dos cuentas antiguas con el mismo correo | Evitar un enlace de recuperación ambiguo. | Correcto. No se generó una notificación. |
| P07 | Error de tabla inexistente | Clasificar el error sin exponer el mensaje privado. | Correcto. Se identificó la categoría y se excluyó el contenido privado. |
| P08 | Clave de cifrado inválida | Identificar el problema de la clave. | Correcto. Se obtuvo la categoría application_key_invalid. |
| P09 | Inicio, cierre y acceso al panel | Permitir el acceso válido y proteger el panel para invitados. | Correcto. Se inició y cerró la sesión, y se redirigió al invitado. |
| P10 | Contraseña incorrecta | Rechazar el acceso. | Correcto. Se mostró un error de validación y el usuario siguió sin sesión. |
| P11 | Filtrado de rutinas de casa y gimnasio | Separar las plantillas y su material. | Correcto. Casa mostró ejercicios sin material y gimnasio incluyó máquinas y mancuernas. |
| P12 | Creación de rutina | Guardar la rutina con ejercicios y ajustes. | Correcto. Se guardaron la rutina, las series, las repeticiones y el descanso. |
| P13 | Edición y eliminación por el propietario | Actualizar los datos y permitir borrar la rutina. | Correcto. Se modificaron la rutina y sus series, y después se eliminó. |
| P14 | Rutina con datos inválidos | Rechazar el formulario incompleto. | Correcto. Se detectaron errores y no se creó la rutina. |
| P15 | Rutina privada de otra persona | Impedir la consulta, edición y eliminación. | Correcto. La consulta devolvió 404 y la edición y el borrado, 403. |
| P16 | Sesión de 30 minutos con dos ejercicios | Guardar la sesión y sumar 50 XP. | Correcto. Se guardó la sesión con 50 XP y se actualizó el total. |
| P17 | Duración de cuatro minutos | Rechazar la duración inferior al mínimo. | Correcto. Se produjo un error y no se guardó la sesión. |
| P18 | Rutina sin ejercicios | Impedir registrar la sesión. | Correcto. Se recibió 422 y no se creó la sesión. |
| P19 | Sexta sesión del día | Aplicar el límite de cinco sesiones. | Correcto. Se rechazó el sexto registro y se conservaron cinco sesiones. |
| P20 | Ranking global y nacional | Ordenar por XP y filtrar por país. | Correcto. Ambos listados respetaron el orden y el filtro nacional. |
| P21 | Panel con 1500 XP | Mostrar el nivel Plata. | Correcto. El panel indicó Plata. |
| P22 | Acceso al catálogo y ejercicio utilizado | Restringir el catálogo al administrador y proteger ejercicios usados. | Correcto. El usuario recibió 403 y se impidió borrar el ejercicio vinculado. |

## Errores corregidos

- La conexión local a MySQL se restableció al iniciar el servicio de XAMPP y ejecutar las migraciones.
- Se indicó `routine_exercise` en la relación de rutinas para corregir el error 500 causado por el nombre de la tabla intermedia.
- Se diferenciaron las plantillas y los ejercicios de casa y gimnasio según el material disponible.
- Se normalizaron los correos y se ajustó el flujo de recuperación de contraseña.

## Repetición y límites

Ejecutar `php artisan test` con una base de pruebas exclusiva. Los casos funcionales adicionales están en `tests/Feature/ProjectVerificationTest.php` y las pruebas unitarias en `tests/Unit/ProductionErrorReporterTest.php`.

La entrega real de correo y la integración completa con TiDB desde Vercel requieren comprobaciones en producción. La suite utilizó SQLite y notificaciones simuladas.
