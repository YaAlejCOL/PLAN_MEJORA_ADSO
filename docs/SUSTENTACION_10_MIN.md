# Guion de sustentación — máximo 10 minutos

Antes de iniciar: Apache y MySQL activos, base importada, proyecto en `htdocs`, cuenta admin lista, Postman importado y emulador iniciado. Usa un aprendiz de prueba identificable; no expongas datos personales reales.

| Tiempo | Demostración |
|---|---|
| 0:00–0:45 | Presenta objetivo y arquitectura: navegador → PHP → PDO/MySQL; API comparte tabla; Kotlin consulta API. |
| 0:45–1:30 | Muestra login, explica el hash y sesión; prueba URL protegida sin autenticación si el tiempo lo permite. |
| 1:30–3:30 | Registra aprendiz; muestra listado; edita un dato y guarda; elimina una fila de prueba con confirmación. Explica validaciones y prepared statements. |
| 3:30–5:00 | Ejecuta GET y una mutación Postman. Muestra JSON/status y cómo `id` permite comprobar el mismo registro. |
| 5:00–6:30 | Repite login si salió; genera reporte, filtra por estado/programa y muestra conteos y exportación CSV o PDF. |
| 6:30–8:30 | Abre app Android y recarga. Identifica `10.0.2.2` y los campos recibidos del GET. |
| 8:30–9:30 | Resume manejo de sesión, API, datos reales y evidencia. Responde una pregunta técnica identificando el archivo de validación o conexión. |
| 9:30–10:00 | Cierra mostrando la estructura del proyecto y su checklist de evidencias. |

Mantén visible solo una fila de prueba. No afirmes una prueba como realizada si no se ejecutó durante la preparación o demostración. Si la instructora pide cambiar una validación, señala `validate_apprentice()` en `backend/includes/bootstrap.php`; conexión DB: `db()` en el mismo archivo; endpoint: `backend/api/aprendices.php`; cliente móvil: `MainActivity.kt`.
