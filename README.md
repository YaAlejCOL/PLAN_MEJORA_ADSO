# Plan de Mejoramiento ADSO — Gestión de aprendices

Aplicación web independiente para evidenciar las seis actividades del taller ADSO. No depende de PANIA ni reutiliza sus archivos.

## Tecnologías y arquitectura

- Interfaz: HTML5, CSS3, Bootstrap 5 y JavaScript.
- Servidor: PHP 8+ (PDO, sesiones, `password_hash`/`password_verify`).
- Persistencia: MySQL / MariaDB en XAMPP.
- API REST: JSON, GET/POST/PUT/DELETE.
- Móvil: Android Studio, Kotlin y `HttpURLConnection`.
- Pruebas API: colección Postman en `tests/`.

El navegador envía formularios al backend PHP; PHP valida y consulta MySQL con prepared statements. La API comparte la misma capa PDO/base de datos. El cliente Kotlin consume GET de la API. Los reportes se generan mediante consultas a MySQL, no desde datos escritos en las vistas.

## Estructura

```text
PLAN_MEJORA_ADSO/
├── backend/                 # login, dashboard, CRUD, informes y API
│   ├── api/aprendices.php
│   ├── includes/bootstrap.php
│   └── setup_admin.php
├── database/base_datos.sql
├── frontend/assets/          # estilos y JavaScript compartidos
├── mobile/AprendicesADSO/    # proyecto Android Studio/Kotlin
├── storage/sessions/        # sesiones PHP locales
├── evidencias/01...06/       # destinos y guías de capturas reales
├── tests/                    # colección Postman
├── docs/                     # actividades, pruebas y sustentación
└── README.md
```

## Requisitos

- XAMPP con Apache, PHP 8+ y MySQL/MariaDB; extensiones PDO MySQL y mbstring.
- Android Studio con JDK y Android SDK (compile SDK 35).
- Postman para correr la colección.
- Navegador actualizado.

## Instalación local

1. Copia la carpeta `PLAN_MEJORA_ADSO` dentro de `C:\xampp\htdocs\` (o el directorio `htdocs` de tu XAMPP).
2. Inicia Apache y MySQL desde el panel de XAMPP.
3. En phpMyAdmin importa `database/base_datos.sql`. Se crea `plan_mejora_adso` con tablas, índices y tres aprendices de demostración.
4. Revisa `backend/config.php`. En XAMPP por defecto MySQL suele usar `root` sin clave; si tu instalación usa otra clave, ajústala allí.
5. Desde PowerShell/CMD, en la carpeta del proyecto ejecuta `php backend/setup_admin.php` una sola vez. Genera el hash con `password_hash()` y crea `admin`. Credencial inicial: `admin` / `Admin123!`. Cambia la clave desde el menú Mi cuenta (se requiere la actual y mínimo 12 caracteres).
6. Abre `http://localhost/PLAN_MEJORA_ADSO/backend/login.php`.

No publiques esta configuración de demostración en un servidor abierto. El script setup no cambia una cuenta `admin` que ya exista.

## Uso

- Dashboard: conteos consultados desde la base.
- Aprendices: alta, listado/consulta individual, edición y eliminación con confirmación.
- Reportes: filtro por estado y programa, cifras generales, exportación CSV UTF-8 e impresión/Guardar como PDF.
- Logout: POST con protección CSRF e invalidación de la sesión.
- La validación del servidor es obligatoria; JavaScript no decide la validez final.

## API REST

URL base: `http://localhost/PLAN_MEJORA_ADSO/backend/api/aprendices.php`.

- `GET /aprendices.php` lista, devuelve `{success,data,meta}`.
- `GET /aprendices.php?id=1` consulta uno.
- `POST /aprendices.php` recibe objeto JSON con documento, nombre, correo, programa, estado.
- `PUT /aprendices.php?id=1` recibe `id` (en query o body) y los campos completos.
- `DELETE /aprendices.php?id=1` elimina uno.

Errores JSON: 400 JSON/ID inválido, 404 no existe, 409 documento duplicado, 413 cuerpo mayor a 64 KB, 422 validación, 405 método no permitido, 500 fallo interno. La respuesta mantiene `success`; éxito usa `data` y, cuando aplica, `meta`/`message`.

Importa `tests/Plan_Mejora_ADSO.postman_collection.json` en Postman. Ejecuta en orden GET, POST (guarda ID automáticamente), PUT, DELETE. Los casos negativos indican el código esperado en el nombre. Restablece `learner_id` si el entorno de Postman ya guardó uno eliminado.

## Aplicación Android

1. Abre `mobile/AprendicesADSO` en Android Studio y deja que Gradle sincronice.
2. Inicia Apache y MySQL, importa los datos y verifica primero el GET en navegador/Postman.
3. Ejecuta la app en emulador estándar. Su URL es `10.0.2.2` y está configurada en `MainActivity.kt`.
4. Para teléfono físico, conecta computador y teléfono a la misma red y cambia `endpoint` por la IP LAN del computador (por ejemplo `http://192.168.1.20/PLAN_MEJORA_ADSO/backend/api/aprendices.php`). Permite el tráfico HTTP local en el firewall.
5. La pantalla presenta carga, lista nombre/documento, botón recargar y mensaje de lista vacía o error.

La app no incluye Gradle Wrapper; Android Studio puede generar/sincronizar Gradle según su instalación. `usesCleartextTraffic` se habilita para HTTP local del taller; producción debe usar HTTPS.

## Pruebas y límites de esta entrega

Se validó la sintaxis de los 10 archivos PHP y se probaron login GET (200), validación vacía (200), protección de ruta (302) y JSON mal formado (400). El servicio MySQL activo rechazó la conexión PDO root sin contraseña, por lo que no se ejecutaron CRUD, API positiva, reportes con DB ni integración. Android Studio/SDK y Postman no están instalados; tampoco se generaron capturas. El estado exacto y los pasos pendientes están en `docs/PRUEBAS_Y_EVIDENCIAS.md`; guarda evidencias auténticas en `evidencias/` después de conectar una base de pruebas e instalar las herramientas faltantes.

## Documentos

- `docs/ACTIVIDADES.md`: resumen de lo implementado en las seis actividades y criterios.
- `docs/PRUEBAS_Y_EVIDENCIAS.md`: pruebas, resultados verificables y guía de capturas.
- `docs/SUSTENTACION_10_MIN.md`: guion de demostración de máximo 10 minutos.
