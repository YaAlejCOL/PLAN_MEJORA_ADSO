<?php
// Ejecutar una sola vez desde terminal: php backend/setup_admin.php
// Crea la cuenta demo solamente si aún no existe.
if (PHP_SAPI !== 'cli') { http_response_code(404); exit; }
require_once __DIR__.'/includes/bootstrap.php';
try {$q=db()->prepare('SELECT id FROM usuarios WHERE usuario=?');$q->execute(['admin']);if($q->fetch()){echo "La cuenta admin ya existe; no se modificó.\n";exit(0);} $hash=password_hash('Admin123!',PASSWORD_DEFAULT);$q=db()->prepare('INSERT INTO usuarios(nombre,usuario,password_hash) VALUES(?,?,?)');$q->execute(['Administrador ADSO','admin',$hash]);echo "Cuenta creada: admin / Admin123! Cambia la contraseña después de ingresar.\n";}catch(Throwable $e){fwrite(STDERR,"No se pudo crear la cuenta: ".$e->getMessage()."\n");exit(1);}
