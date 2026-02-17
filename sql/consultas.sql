-- =============================================================================
-- SISTEMA DE AUTENTICACIÓN EN PHP 8 - CONSULTAS SQL ÚTILES
-- =============================================================================

-- Crear la base de datos
CREATE DATABASE IF NOT EXISTS autenticacion 
CHARACTER SET utf8mb4 
COLLATE utf8mb4_unicode_ci;

USE autenticacion;

-- =============================================================================
-- TABLA: USUARIOS
-- =============================================================================

CREATE TABLE IF NOT EXISTS usuarios (
    id INT PRIMARY KEY AUTO_INCREMENT,
    nombre VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    contraseña VARCHAR(255) NOT NULL,
    fecha_registro TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    fecha_actualizacion TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    activo BOOLEAN DEFAULT 1,
    INDEX idx_email (email),
    INDEX idx_activo (activo)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =============================================================================
-- TABLA: SESIONES
-- =============================================================================

CREATE TABLE IF NOT EXISTS sesiones (
    id INT PRIMARY KEY AUTO_INCREMENT,
    usuario_id INT NOT NULL,
    session_id VARCHAR(128) NOT NULL UNIQUE,
    ip_address VARCHAR(45),
    user_agent VARCHAR(255),
    inicio TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    ultimaActividad TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    activa BOOLEAN DEFAULT 1,
    FOREIGN KEY (usuario_id) REFERENCES usuarios(id) ON DELETE CASCADE,
    INDEX idx_usuario_id (usuario_id),
    INDEX idx_session_id (session_id),
    INDEX idx_activa (activa)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =============================================================================
-- TABLA: REMEMBER_TOKENS (Cookies de "Recordarme")
-- =============================================================================

CREATE TABLE IF NOT EXISTS remember_tokens (
    id INT PRIMARY KEY AUTO_INCREMENT,
    usuario_id INT NOT NULL,
    token VARCHAR(255) NOT NULL UNIQUE,
    selector VARCHAR(255) NOT NULL UNIQUE,
    fecha_expiracion DATETIME NOT NULL,
    creado TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (usuario_id) REFERENCES usuarios(id) ON DELETE CASCADE,
    INDEX idx_usuario_id (usuario_id),
    INDEX idx_selector (selector),
    INDEX idx_expiracion (fecha_expiracion)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =============================================================================
-- TABLA: AUDITORIA_LOGIN
-- =============================================================================

CREATE TABLE IF NOT EXISTS auditoria_login (
    id INT PRIMARY KEY AUTO_INCREMENT,
    usuario_id INT,
    email VARCHAR(100),
    ip_address VARCHAR(45),
    user_agent VARCHAR(255),
    exitoso BOOLEAN,
    razon VARCHAR(255),
    fecha TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (usuario_id) REFERENCES usuarios(id) ON DELETE SET NULL,
    INDEX idx_usuario_id (usuario_id),
    INDEX idx_email (email),
    INDEX idx_fecha (fecha),
    INDEX idx_exitoso (exitoso)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =============================================================================
-- CONSULTAS ÚTILES
-- =============================================================================

-- Obtener todos los usuarios registrados
SELECT id, nombre, email, fecha_registro, activo 
FROM usuarios 
ORDER BY fecha_registro DESC;

-- Obtener sesiones activas de un usuario específico
SELECT 
    s.id,
    s.session_id,
    s.ip_address,
    s.user_agent,
    s.inicio,
    s.ultimaActividad,
    u.nombre
FROM sesiones s
JOIN usuarios u ON s.usuario_id = u.id
WHERE s.usuario_id = 1 AND s.activa = 1
ORDER BY s.ultimaActividad DESC;

-- Obtener intentos de login fallidos en las últimas 24 horas
SELECT 
    email,
    COUNT(*) as intentos_fallidos,
    MIN(fecha) as primer_intento,
    MAX(fecha) as ultimo_intento,
    GROUP_CONCAT(DISTINCT ip_address) as ips
FROM auditoria_login
WHERE exitoso = 0 AND fecha >= DATE_SUB(NOW(), INTERVAL 24 HOUR)
GROUP BY email
ORDER BY intentos_fallidos DESC;

-- Obtener historial de login de un usuario
SELECT 
    email,
    ip_address,
    SUBSTRING(user_agent, 1, 50) as navegador,
    exitoso,
    razon,
    fecha
FROM auditoria_login
WHERE usuario_id = 1
ORDER BY fecha DESC
LIMIT 20;

-- Obtener sesiones inactivas (más de 1 hora sin actividad)
SELECT 
    s.id,
    u.nombre,
    u.email,
    s.ip_address,
    s.ultimaActividad,
    TIMESTAMPDIFF(MINUTE, s.ultimaActividad, NOW()) as minutos_sin_actividad
FROM sesiones s
JOIN usuarios u ON s.usuario_id = u.id
WHERE s.activa = 1 
AND s.ultimaActividad < DATE_SUB(NOW(), INTERVAL 60 MINUTE)
ORDER BY s.ultimaActividad ASC;

-- Obtener tokens de "Recordarme" expirados
SELECT 
    rt.id,
    u.nombre,
    u.email,
    rt.fecha_expiracion
FROM remember_tokens rt
JOIN usuarios u ON rt.usuario_id = u.id
WHERE rt.fecha_expiracion < NOW();

-- Eliminar tokens expirados
DELETE FROM remember_tokens 
WHERE fecha_expiracion < NOW();

-- Cerrar todas las sesiones de un usuario
UPDATE sesiones 
SET activa = 0 
WHERE usuario_id = 1;

-- Obtener estadísticas de login por día
SELECT 
    DATE(fecha) as fecha,
    COUNT(*) as total_intentos,
    SUM(CASE WHEN exitoso = 1 THEN 1 ELSE 0 END) as exitosos,
    SUM(CASE WHEN exitoso = 0 THEN 1 ELSE 0 END) as fallidos
FROM auditoria_login
WHERE fecha >= DATE_SUB(NOW(), INTERVAL 30 DAY)
GROUP BY DATE(fecha)
ORDER BY fecha DESC;

-- Obtener IPs sospechosas (múltiples intentos fallidos)
SELECT 
    ip_address,
    COUNT(*) as intentos_fallidos,
    GROUP_CONCAT(DISTINCT email) as emails_intentados,
    MAX(fecha) as ultimo_intento
FROM auditoria_login
WHERE exitoso = 0 AND fecha >= DATE_SUB(NOW(), INTERVAL 7 DAY)
GROUP BY ip_address
HAVING COUNT(*) >= 3
ORDER BY intentos_fallidos DESC;

-- Obtener usuarios activos en los últimos 7 días
SELECT DISTINCT
    u.id,
    u.nombre,
    u.email,
    MAX(a.fecha) as ultimo_acceso
FROM usuarios u
JOIN auditoria_login a ON u.id = a.usuario_id
WHERE a.exitoso = 1 AND a.fecha >= DATE_SUB(NOW(), INTERVAL 7 DAY)
GROUP BY u.id
ORDER BY ultimo_acceso DESC;

-- Obtener detalles completos de sesiones activas
SELECT 
    u.id as usuario_id,
    u.nombre,
    u.email,
    s.id as sesion_id,
    s.ip_address,
    CASE 
        WHEN s.user_agent LIKE '%Chrome%' THEN 'Chrome'
        WHEN s.user_agent LIKE '%Firefox%' THEN 'Firefox'
        WHEN s.user_agent LIKE '%Safari%' THEN 'Safari'
        WHEN s.user_agent LIKE '%Edge%' THEN 'Edge'
        ELSE 'Otro'
    END as navegador,
    s.inicio,
    s.ultimaActividad,
    TIMESTAMPDIFF(MINUTE, s.inicio, NOW()) as minutos_desde_inicio,
    TIMESTAMPDIFF(MINUTE, s.ultimaActividad, NOW()) as minutos_inactivo
FROM sesiones s
JOIN usuarios u ON s.usuario_id = u.id
WHERE s.activa = 1
ORDER BY s.ultimaActividad DESC;

-- Estadísticas generales de seguridad
SELECT 
    'Total usuarios' as metrica,
    COUNT(DISTINCT id) as valor
FROM usuarios
UNION ALL
SELECT 
    'Usuarios activos',
    COUNT(DISTINCT id)
FROM usuarios
WHERE activo = 1
UNION ALL
SELECT 
    'Sesiones activas',
    COUNT(DISTINCT id)
FROM sesiones
WHERE activa = 1
UNION ALL
SELECT 
    'Tokens recordarme',
    COUNT(DISTINCT id)
FROM remember_tokens
WHERE fecha_expiracion > NOW()
UNION ALL
SELECT 
    'Intentos fallidos hoy',
    COUNT(DISTINCT id)
FROM auditoria_login
WHERE exitoso = 0 AND DATE(fecha) = CURDATE();

-- Desactivar un usuario
UPDATE usuarios 
SET activo = 0 
WHERE id = 1;

-- Eliminar un usuario por completo (datos en cascada)
DELETE FROM usuarios 
WHERE id = 1;

-- Limpiar tabla de auditoría (datos más de 90 días)
DELETE FROM auditoria_login 
WHERE fecha < DATE_SUB(NOW(), INTERVAL 90 DAY);

-- Obtener dispositivos únicos por usuario
SELECT 
    usuario_id,
    COUNT(DISTINCT ip_address) as dispositivos_unicos,
    COUNT(DISTINCT user_agent) as navegadores_unicos
FROM sesiones
WHERE activa = 1
GROUP BY usuario_id;

-- Detectar posible compenetración (cambio de IP)
SELECT 
    u.nombre,
    u.email,
    a1.ip_address as ip_anterior,
    a2.ip_address as ip_nueva,
    a1.fecha as fecha_anterior,
    a2.fecha as fecha_nueva,
    TIMESTAMPDIFF(MINUTE, a1.fecha, a2.fecha) as diferencia_minutos
FROM auditoria_login a1
JOIN auditoria_login a2 ON a1.usuario_id = a2.usuario_id
JOIN usuarios u ON a1.usuario_id = u.id
WHERE a1.ip_address != a2.ip_address 
AND a1.exitoso = 1 
AND a2.exitoso = 1
AND a2.fecha > a1.fecha
AND TIMESTAMPDIFF(MINUTE, a1.fecha, a2.fecha) < 5
ORDER BY a2.fecha DESC;

-- =============================================================================
-- BACKUP Y MANTENIMIENTO
-- =============================================================================

-- Crear backup de una tabla
-- En terminal: mysqldump -u root autenticacion usuarios > backup_usuarios.sql

-- Restaurar desde backup
-- En terminal: mysql -u root autenticacion < backup_usuarios.sql

-- Ver tamaño de las tablas
SELECT 
    table_name,
    ROUND(((data_length + index_length) / 1024 / 1024), 2) as tamaño_mb
FROM information_schema.TABLES
WHERE table_schema = 'autenticacion'
ORDER BY (data_length + index_length) DESC;

-- =============================================================================
-- FIN DEL ARCHIVO SQL
-- =============================================================================
