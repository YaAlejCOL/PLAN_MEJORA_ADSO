CREATE DATABASE IF NOT EXISTS plan_mejora_adso CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE plan_mejora_adso;
CREATE TABLE IF NOT EXISTS usuarios (
 id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 nombre VARCHAR(120) NOT NULL,
 usuario VARCHAR(80) NOT NULL UNIQUE,
 password_hash VARCHAR(255) NOT NULL,
 activo TINYINT(1) NOT NULL DEFAULT 1,
 creado_en TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;
CREATE TABLE IF NOT EXISTS aprendices (
 id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 documento VARCHAR(30) NOT NULL UNIQUE,
 nombre VARCHAR(120) NOT NULL,
 correo VARCHAR(190) NOT NULL,
 programa VARCHAR(120) NOT NULL,
 estado ENUM('Activo','Inactivo') NOT NULL DEFAULT 'Activo',
 creado_en TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
 actualizado_en TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
 INDEX idx_aprendices_estado (estado),
 INDEX idx_aprendices_programa (programa),
 INDEX idx_aprendices_nombre (nombre)
) ENGINE=InnoDB;
INSERT IGNORE INTO aprendices (documento,nombre,correo,programa,estado) VALUES
('1001234567','Laura Méndez','laura@example.com','ADSO','Activo'),
('1002345678','Carlos Pérez','carlos@example.com','ADSO','Activo'),
('1003456789','Diana Ruiz','diana@example.com','ADSO','Inactivo');
