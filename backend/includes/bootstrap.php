<?php
declare(strict_types=1);
require_once __DIR__ . '/../config.php';
function db(): PDO {
 static $pdo = null;
 if ($pdo instanceof PDO) return $pdo;
 $pdo = new PDO('mysql:host='.DB_HOST.';dbname='.DB_NAME.';charset=utf8mb4', DB_USER, DB_PASS, [PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION, PDO::ATTR_DEFAULT_FETCH_MODE=>PDO::FETCH_ASSOC, PDO::ATTR_EMULATE_PREPARES=>false]);
 return $pdo;
}
function e(?string $value): string { return htmlspecialchars($value ?? '', ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); }
function start_secure_session(): void {
 if (session_status() === PHP_SESSION_ACTIVE) return;
 ini_set('session.use_strict_mode', '1');
 ini_set('session.save_path', dirname(__DIR__, 2) . DIRECTORY_SEPARATOR . 'storage' . DIRECTORY_SEPARATOR . 'sessions');
 session_set_cookie_params(['httponly'=>true, 'secure'=>!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off', 'samesite'=>'Lax']);
 session_start();
}
function require_login(): void { start_secure_session(); if (empty($_SESSION['user_id'])) { header('Location: login.php'); exit; } }
function csrf_token(): string { start_secure_session(); if (empty($_SESSION['csrf'])) $_SESSION['csrf']=bin2hex(random_bytes(32)); return $_SESSION['csrf']; }
function verify_csrf(): void { start_secure_session(); if (!hash_equals($_SESSION['csrf'] ?? '', $_POST['csrf'] ?? '')) { http_response_code(419); exit('Solicitud vencida. Recarga la página e intenta de nuevo.'); } }
function flash(string $type, string $message): void { start_secure_session(); $_SESSION['flash']=['type'=>$type,'message'=>$message]; }
function take_flash(): ?array { start_secure_session(); $f=$_SESSION['flash'] ?? null; unset($_SESSION['flash']); return $f; }
function render_header(string $title): void { $user=$_SESSION['user_name'] ?? ''; $msg=take_flash(); ?>
<!doctype html><html lang="es"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title><?=e($title)?> · Plan de Mejora ADSO</title><link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"><link href="../frontend/assets/css/app.css" rel="stylesheet"></head><body><nav class="navbar navbar-expand-lg navbar-dark bg-primary"><div class="container"><a class="navbar-brand fw-bold" href="index.php">ADSO · Aprendices</a><button class="navbar-toggler" data-bs-toggle="collapse" data-bs-target="#nav"><span class="navbar-toggler-icon"></span></button><div id="nav" class="collapse navbar-collapse"><div class="navbar-nav me-auto"><a class="nav-link" href="index.php">Dashboard</a><a class="nav-link" href="aprendices.php">Aprendices</a><a class="nav-link" href="reportes.php">Reportes</a><a class="nav-link" href="cambiar_clave.php">Mi cuenta</a></div><span class="navbar-text me-3"><?=e($user)?></span><form method="post" action="logout.php"><input type="hidden" name="csrf" value="<?=e(csrf_token())?>"><button class="btn btn-outline-light btn-sm">Cerrar sesión</button></form></div></div></nav><main class="container py-4">
<?php if ($msg): ?><div class="alert alert-<?=e($msg['type'])?> alert-dismissible fade show" role="alert"><?=e($msg['message'])?><button class="btn-close" data-bs-dismiss="alert"></button></div><?php endif; ?>
<?php }
function render_footer(): void { ?><footer class="container py-4 text-secondary small">Plan de Mejoramiento ADSO · PHP + MySQL · datos consultados desde la base de datos</footer><script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script><script src="../frontend/assets/js/app.js"></script></main></body></html><?php }
function validate_apprentice(array $in): array {
 $data=['documento'=>trim((string)($in['documento']??'')), 'nombre'=>trim((string)($in['nombre']??'')), 'correo'=>trim((string)($in['correo']??'')), 'programa'=>trim((string)($in['programa']??'')), 'estado'=>(string)($in['estado']??'')];
 foreach (['documento','nombre','correo','programa','estado'] as $key) if ($data[$key]==='') throw new InvalidArgumentException('Todos los campos son obligatorios.');
 if (!filter_var($data['correo'], FILTER_VALIDATE_EMAIL)) throw new InvalidArgumentException('El correo no tiene un formato válido.');
 if (!in_array($data['estado'], ['Activo','Inactivo'], true)) throw new InvalidArgumentException('El estado debe ser Activo o Inactivo.');
 if (mb_strlen($data['documento'])>30 || mb_strlen($data['nombre'])>120 || mb_strlen($data['correo'])>190 || mb_strlen($data['programa'])>120) throw new InvalidArgumentException('Uno o más campos superan la longitud permitida.');
 return $data;
}
