CREATE DATABASE IF NOT EXISTS autenticacion CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE autenticacion;

DROP TABLE IF EXISTS auditoria_login;
DROP TABLE IF EXISTS remember_tokens;
DROP TABLE IF EXISTS sesiones;
DROP TABLE IF EXISTS usuarios;

CREATE TABLE usuarios (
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

CREATE TABLE sesiones (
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

CREATE TABLE remember_tokens (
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

CREATE TABLE auditoria_login (
    id INT PRIMARY KEY AUTO_INCREMENT,
    usuario_id INT,
    email VARCHAR(100),
    ip_address VARCHAR(45),
    user_agent VARCHAR(255),
    exitoso BOOLEAN,
    razon VARCHAR(255),
    fecha TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (usuario_id) REFERENCES usuarios(id) ON DELETE SET NULL,
    INDEX idx_fecha (fecha),
    INDEX idx_usuario_id (usuario_id),
    INDEX idx_exitoso (exitoso)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO usuarios (nombre, email, contraseña) VALUES 
('Demo User', 'demo@example.com', '$2y$12$OIX4.t.sWdsDNNuHlQRfKe8HLPNNJMgpqCJL1zLYU7xJH7kVqPKEG'),
('Anthony Saúl García', 'anthony@example.com', '$2y$12$OIX4.t.sWdsDNNuHlQRfKe8HLPNNJMgpqCJL1zLYU7xJH7kVqPKEG'),
('María José López', 'maria@example.com', '$2y$12$OIX4.t.sWdsDNNuHlQRfKe8HLPNNJMgpqCJL1zLYU7xJH7kVqPKEG'),
('José María Rodríguez', 'jose@example.com', '$2y$12$OIX4.t.sWdsDNNuHlQRfKe8HLPNNJMgpqCJL1zLYU7xJH7kVqPKEG');
