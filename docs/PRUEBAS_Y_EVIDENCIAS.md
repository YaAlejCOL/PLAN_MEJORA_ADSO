# Pruebas y evidencias

## Estado honesto de ejecución

- PHP 8.1.25 está disponible en `C:\xampp\php\php.exe`; `pdo_mysql` y `mbstring` están habilitados. Los 10 archivos PHP fueron validados con `php -l` sin errores.
- Se levantó el servidor PHP de desarrollo sobre el proyecto: `GET /login.php` respondió HTTP 200 con el formulario. El envío vacío con token CSRF respondió HTTP 200 y mostró el mensaje de campos obligatorios. La ruta protegida `GET /index.php` sin autenticación respondió HTTP 302 hacia `login.php` sin warnings de sesión.
- Un POST a la API con JSON mal formado respondió HTTP 400 con JSON `{success:false,...}`. Postman collection se parseó como JSON y contiene nueve solicitudes.
- MySQL/MariaDB está instalado y el puerto local 3306 responde, pero el servicio activo es `MySQL80`; el acceso PDO como `root` sin contraseña fue rechazado (1045). No se importó ni modificó una base existente. Por esto los casos positivos de CRUD/API/reportes y la configuración real con XAMPP MySQL quedan pendientes hasta ajustar `backend/config.php` y conectar una instancia de prueba.
- Android Studio, Android SDK/adb y Postman no se encontraron en ubicaciones habituales. Android y las capturas no se ejecutaron ni se inventaron.


## Matriz de pruebas manuales

| Actividad | Caso | Resultado esperado | Ejecutado aquí |
|---|---|---|---|
| 1 | Login vacío | Mensaje de campos obligatorios; no crea sesión | Sí: HTTP 200, mensaje validado |
| 1 | Credenciales erróneas | Mensaje genérico, sesión no creada | No |
| 1 | Login correcto | Dashboard; `session_regenerate_id` | No |
| 1 | Abrir `index.php` sin login | Redirección a `login.php` | Sí: HTTP 302, sin warnings |
| 1 | Navegar a CRUD y volver | Sesión permanece en navegador | No |
| 1 | Logout y abrir dashboard | Vuelve al login | No |
| 2 | Crear válido | Confirmación; fila visible en listado y MySQL | No |
| 2 | Registro individual | `aprendices.php?action=edit&id=...` carga fila | No |
| 2 | Actualizar / eliminar | Confirmación visible; datos cambian / fila desaparece | No |
| 2 | Duplicado, vacío y correo inválido | Rechazo servidor; sin nueva fila | No |
| 3 | GET / POST / PUT / DELETE | JSON y 200/201; cambios en tabla real | Solo JSON inválido: HTTP 400 JSON. Casos DB pendientes |
| 3 | JSON mal formado, correo inválido, duplicado, ID inexistente | JSON 400 / 422 / 409 / 404 | No |
| 4 | Alta → editar → API → informe | Mismo ID/documento/dato actualizado en los tres | No |
| 5 | Filtro estado/programa | Filas filtradas; totales generales siguen describiendo tabla completa | No |
| 5 | CSV e impresión | CSV abre correctamente; diálogo permite Guardar como PDF | No |
| 6 | Abrir emulador y recargar | Nombres y documentos de la respuesta GET | No, Android SDK ausente |
| 6 | API detenida / lista vacía | Mensaje entendible sin cierre de app | No |
| UI | Reducir viewport a móvil | Navegación colapsable y tablas desplazables | No, navegador de prueba ausente |

## Cómo ejecutar y anotar resultados

1. Sigue el apartado de instalación del README.
2. En XAMPP, importa SQL y ejecuta setup de admin. Visita cada flujo en el orden de arriba.
3. En Postman importa `tests/Plan_Mejora_ADSO.postman_collection.json`; inicia desde GET. Comprueba status, JSON y fila en phpMyAdmin. La colección crea un aprendiz de prueba y elimina el ID guardado al final.
4. Guarda capturas reales dentro de las carpetas correspondientes. No edites las capturas para sugerir un resultado distinto.
5. Abre Android Studio, inicia emulador y confirma la misma fila de MySQL contra la app.
6. Completa un registro de resultados con fecha, versión de PHP/MySQL/Android, resultado (APROBADO/FALLIDO/PENDIENTE) y observación por caso. Corrige cualquier fallo y vuelve a ejecutar el caso.

## Lista exacta de capturas

- `evidencias/01_autenticacion/`: formulario; dashboard con login correcto; intento protegido en ventana privada; pantalla/login después de cerrar sesión.
- `evidencias/02_crud/`: formulario y confirmación de alta; tabla; edición guardada; confirmación de borrado; validaciones negativas.
- `evidencias/03_api/`: GET, POST, PUT y DELETE en Postman con status/JSON visibles; adicionalmente caso inválido y 404.
- `evidencias/04_integracion/`: misma fila en formulario/listado, luego JSON API y reporte tras modificación.
- `evidencias/05_reportes/`: reporte sin filtro y total; filtro aplicado; archivo CSV o PDF abierto.
- `evidencias/06_movil/`: proyecto Android Studio abierto; app con listado desde API; si se puede, recarga y caso vacío/error.

Cada imagen debe capturarse desde la app o la herramienta de prueba ejecutándose en tu computador. La guía de sustentación lista el orden recomendado.
