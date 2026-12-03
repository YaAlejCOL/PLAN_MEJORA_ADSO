# Actividades implementadas y criterios de evaluación

La tabla de puntajes corresponde al taller original y suma 100 puntos. El código por sí solo no demuestra ejecución: consultar `PRUEBAS_Y_EVIDENCIAS.md` para distinguir la implementación de las verificaciones que aún requieren XAMPP y Android Studio.

| Actividad y puntaje | Implementación en el proyecto | Evidencia que se debe obtener al ejecutar |
|---|---|---|
| 1. Autenticación — 15 | `backend/login.php`: validación servidor, consultas PDO, `password_verify`, `session_regenerate_id`; cookies HttpOnly/SameSite y páginas protegidas; `logout.php` destruye la sesión; formularios POST usan CSRF. `setup_admin.php` genera hash con `password_hash`. | Capturas de login, acceso exitoso, URL protegida sin sesión redirigida a login y acceso rechazado luego de salir. |
| 2. CRUD — 20 | `backend/aprendices.php`: crear/listar/consultar por ID/actualizar/eliminar; prepared statements; documento único en aplicación y DB; correo y obligatorios validados; confirmación y estado vacío. | Capturas de alta, listado, modificación y eliminación; intentos duplicado, incompleto y correo inválido. |
| 3. API REST — 15 | `backend/api/aprendices.php`: GET colección/detalle, POST, PUT, DELETE; JSON consistente, códigos HTTP, validación, errores y conflicto de duplicado. Colección importable de Postman. | Ejecutar todas las solicitudes de la colección y registrar status y respuestas JSON. |
| 4. Integración — 20 | Formulario PHP → validación/backend → MySQL; API consulta la misma tabla; el informe consulta los mismos datos; Kotlin consume el GET real. | Seguir el flujo de extremo a extremo y conservar identificador/documento para contrastar vistas y respuesta API. |
| 5. Reportes — 15 | `backend/reportes.php`: SELECT real, tabla, totales, filtro por estado y programa, CSV y diálogo de impresión/PDF. | Captura con filtros y totales; guardar un CSV o PDF generado por la aplicación. |
| 6. Móvil — 15 | `mobile/AprendicesADSO`: pantalla Android Kotlin, GET con JSON, carga, recarga, nombres/documentos, lista vacía y error. | Capturas de proyecto y emulador; contrastar lista contra API y MySQL. |

## Decisiones que corrigen fallas típicas

- Credenciales almacenadas con hash verificable, nunca texto plano.
- Todas las mutaciones web llevan CSRF, método POST, validación de servidor y SQL parametrizado.
- La API devuelve JSON incluso para errores y no presenta formularios HTML.
- Unicidad del documento respaldada tanto por consulta de base como por restricción `UNIQUE`.
- Conteos no se codifican manualmente: son agregaciones SQL reales.
- La app móvil usa `10.0.2.2`, el puente del emulador estándar hacia el host.
- No se incluyen capturas inventadas; las carpetas reservan el destino de las evidencias reales.
