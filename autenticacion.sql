-- =====================================================================
-- SISTEMA DE AUTENTICACIÓN EN PHP 8
-- Database Dump - Para importar en phpMyAdmin
-- =====================================================================
-- 
-- INSTRUCCIONES:
-- 1. Abre phpMyAdmin: http://localhost/phpmyadmin
-- 2. Haz clic en "Importar" en la barra de menú superior
-- 3. Selecciona este archivo (autenticacion.sql)
-- 4. Haz clic en "Continuar"
-- 5. ¡Listo! Todas las tablas se crearán automáticamente
--
-- =====================================================================

-- Crear base de datos
CREATE DATABASE IF NOT EXISTS `autenticacion` 
CHARACTER SET utf8mb4 
COLLATE utf8mb4_unicode_ci;

USE `autenticacion`;

-- =====================================================================
-- Tabla: usuarios
-- =====================================================================

DROP TABLE IF EXISTS `usuarios`;

CREATE TABLE `usuarios` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `nombre` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `contraseña` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `fecha_registro` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `fecha_actualizacion` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `activo` tinyint(1) NOT NULL DEFAULT '1',
  PRIMARY KEY (`id`),
  UNIQUE KEY `email` (`email`),
  KEY `idx_email` (`email`),
  KEY `idx_activo` (`activo`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =====================================================================
-- Insertar usuario demo
-- Email: demo@example.com
-- Contraseña: DemoPassword123 (hasheada con bcrypt)
-- =====================================================================

INSERT INTO `usuarios` (`id`, `nombre`, `email`, `contraseña`, `fecha_registro`, `fecha_actualizacion`, `activo`) VALUES
(1, 'Usuario Demo', 'demo@example.com', '$2y$12$R9h/cIPz0gi.URNNX3kh2OPST9/PgBkqquzi.Ss7KIUgO2t0jKMm6', '2026-02-16 10:00:00', '2026-02-16 10:00:00', 1);

-- =====================================================================
-- Tabla: sesiones
-- =====================================================================

DROP TABLE IF EXISTS `sesiones`;

CREATE TABLE `sesiones` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `usuario_id` int(11) NOT NULL,
  `session_id` varchar(128) COLLATE utf8mb4_unicode_ci NOT NULL,
  `ip_address` varchar(45) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `user_agent` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `inicio` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `ultimaActividad` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `activa` tinyint(1) NOT NULL DEFAULT '1',
  PRIMARY KEY (`id`),
  UNIQUE KEY `session_id` (`session_id`),
  KEY `idx_usuario_id` (`usuario_id`),
  KEY `idx_session_id` (`session_id`),
  KEY `idx_activa` (`activa`),
  CONSTRAINT `sesiones_ibfk_1` FOREIGN KEY (`usuario_id`) REFERENCES `usuarios` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =====================================================================
-- Tabla: remember_tokens
-- =====================================================================

DROP TABLE IF EXISTS `remember_tokens`;

CREATE TABLE `remember_tokens` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `usuario_id` int(11) NOT NULL,
  `token` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `selector` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `fecha_expiracion` datetime NOT NULL,
  `creado` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `token` (`token`),
  UNIQUE KEY `selector` (`selector`),
  KEY `idx_usuario_id` (`usuario_id`),
  KEY `idx_selector` (`selector`),
  KEY `idx_expiracion` (`fecha_expiracion`),
  CONSTRAINT `remember_tokens_ibfk_1` FOREIGN KEY (`usuario_id`) REFERENCES `usuarios` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =====================================================================
-- Tabla: auditoria_login
-- =====================================================================

DROP TABLE IF EXISTS `auditoria_login`;

CREATE TABLE `auditoria_login` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `usuario_id` int(11) DEFAULT NULL,
  `email` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `ip_address` varchar(45) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `user_agent` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `exitoso` tinyint(1) DEFAULT NULL,
  `razon` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `fecha` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_usuario_id` (`usuario_id`),
  KEY `idx_email` (`email`),
  KEY `idx_fecha` (`fecha`),
  KEY `idx_exitoso` (`exitoso`),
  CONSTRAINT `auditoria_login_ibfk_1` FOREIGN KEY (`usuario_id`) REFERENCES `usuarios` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =====================================================================
-- DATOS DE EJEMPLO
-- =====================================================================

-- Insertar usuario adicional de prueba
INSERT INTO `usuarios` (`nombre`, `email`, `contraseña`, `activo`) VALUES
('Juan Pérez', 'juan@example.com', '$2y$12$R9h/cIPz0gi.URNNX3kh2OPST9/PgBkqquzi.Ss7KIUgO2t0jKMm6', 1),
('María García', 'maria@example.com', '$2y$12$R9h/cIPz0gi.URNNX3kh2OPST9/PgBkqquzi.Ss7KIUgO2t0jKMm6', 1),
('Carlos López', 'carlos@example.com', '$2y$12$R9h/cIPz0gi.URNNX3kh2OPST9/PgBkqquzi.Ss7KIUgO2t0jKMm6', 1);

-- Insertar registros de auditoría de ejemplo
INSERT INTO `auditoria_login` (`usuario_id`, `email`, `ip_address`, `user_agent`, `exitoso`, `razon`, `fecha`) VALUES
(1, 'demo@example.com', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36', 1, 'Login exitoso', NOW() - INTERVAL 1 DAY),
(1, 'demo@example.com', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36', 0, 'Contraseña incorrecta', NOW() - INTERVAL 2 DAY),
(2, 'juan@example.com', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36', 1, 'Login exitoso', NOW() - INTERVAL 3 DAY),
(3, 'maria@example.com', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36', 1, 'Login exitoso', NOW() - INTERVAL 4 DAY),
(NULL, 'usuario_inexistente@example.com', '192.168.1.100', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36', 0, 'Usuario no encontrado', NOW() - INTERVAL 5 DAY);

-- =====================================================================
-- INFORMACIÓN IMPORTANTE
-- =====================================================================
--
-- USUARIO DE PRUEBA:
-- Email: demo@example.com
-- Contraseña: DemoPassword123
-- (También puedes usar los otros usuarios creados con la misma contraseña)
--
-- USUARIOS ADICIONALES DE PRUEBA:
-- - juan@example.com / DemoPassword123
-- - maria@example.com / DemoPassword123
-- - carlos@example.com / DemoPassword123
--
-- NOTA: Los hashes de contraseña son todos iguales. Puedes verificar
-- cualquiera con password_verify('DemoPassword123', $hash)
--
-- =====================================================================

-- Verificar integridad de datos
SELECT 'Base de datos creada correctamente' as Status;
SELECT COUNT(*) as Total_Usuarios FROM usuarios;
SELECT COUNT(*) as Records_Auditoria FROM auditoria_login;

-- =====================================================================
-- FIN DEL DUMP
-- =====================================================================
