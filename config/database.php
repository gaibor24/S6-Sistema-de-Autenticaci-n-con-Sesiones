<?php
/**
 * Clase de conexión a la Base de Datos
 * Implementa patrón Singleton con PDO
 */

class Database {
    private static ?self $instancia = null;
    private \PDO $conexion;

    private function __construct() {
        try {
            $dsn = 'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=' . DB_CHARSET;
            
            $this->conexion = new PDO(
                $dsn,
                DB_USER,
                DB_PASS,
                [
                    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                    PDO::ATTR_EMULATE_PREPARES => false,
                    PDO::MYSQL_ATTR_INIT_COMMAND => "SET NAMES utf8mb4 COLLATE utf8mb4_unicode_ci",
                ]
            );
        } catch (PDOException $e) {
            die('Error de conexión: ' . $e->getMessage());
        }
    }

    /**
     * Obtener instancia única de la BD
     */
    public static function obtener(): self {
        if (self::$instancia === null) {
            self::$instancia = new self();
        }
        return self::$instancia;
    }

    /**
     * Obtener conexión PDO
     */
    public function getConexion(): \PDO {
        return $this->conexion;
    }

    /**
     * Preparar y ejecutar consulta
     */
    public function ejecutar(string $sql, array $parametros = []): \PDOStatement {
        $stmt = $this->conexion->prepare($sql);
        $stmt->execute($parametros);
        return $stmt;
    }

    /**
     * Obtener un registro
     */
    public function obtenerUno(string $sql, array $parametros = []): ?array {
        $resultado = $this->ejecutar($sql, $parametros)->fetch();
        return $resultado === false ? null : $resultado;
    }

    /**
     * Obtener todos los registros
     */
    public function obtenerTodos(string $sql, array $parametros = []): array {
        return $this->ejecutar($sql, $parametros)->fetchAll();
    }

    /**
     * Inicializar base de datos con tablas
     */
    public static function inicializar(): void {
        $db = self::obtener();
        
        // Establecer charset desde el inicio
        $db->ejecutar("SET NAMES utf8mb4");
        $db->ejecutar("SET CHARACTER SET utf8mb4");
        
        // Tabla de usuarios
        $db->ejecutar("
            DROP TABLE IF EXISTS sesiones;
        ");
        
        $db->ejecutar("
            DROP TABLE IF EXISTS remember_tokens;
        ");
        
        $db->ejecutar("
            DROP TABLE IF EXISTS auditoria_login;
        ");
        
        $db->ejecutar("
            DROP TABLE IF EXISTS usuarios;
        ");
        
        $db->ejecutar("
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
            ) ENGINE=InnoDB AUTO_INCREMENT=1 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
        ");

        // Tabla de sesiones
        $db->ejecutar("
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
            ) ENGINE=InnoDB AUTO_INCREMENT=1 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
        ");

        // Tabla de tokens de recordarme
        $db->ejecutar("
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
            ) ENGINE=InnoDB AUTO_INCREMENT=1 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
        ");

        // Tabla de auditoría de login
        $db->ejecutar("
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
            ) ENGINE=InnoDB AUTO_INCREMENT=1 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
        ");
    }

    // Evitar clonación
    private function __clone() {}
    
    public function __wakeup() {
        throw new Exception("No se permite deserializar Database");
    }
}
?>
