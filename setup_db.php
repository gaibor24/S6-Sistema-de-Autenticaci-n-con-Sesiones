<?php
/**
 * Script para crear la base de datos desde cero
 */

if (php_sapi_name() !== 'cli') {
    die('Solo CLI');
}

define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_CHARSET', 'utf8mb4');

echo "=== Creando Base de Datos ===\n\n";

try {
    // Conexión SIN base de datos para crearla
    echo "📌 Conectando a servidor MySQL...\n";
    $dsn = 'mysql:host=' . DB_HOST . ';charset=utf8mb4';
    
    $conexion = new PDO(
        $dsn,
        DB_USER,
        DB_PASS,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        ]
    );
    
    echo "✅ Conectado a MySQL\n\n";
    
    // Crear base de datos
    echo "📦 Creando base de datos 'autenticacion'...\n";
    $conexion->exec("DROP DATABASE IF EXISTS autenticacion");
    $conexion->exec("CREATE DATABASE autenticacion CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
    echo "✅ Base de datos creada\n\n";
    
    // Seleccionar base de datos
    echo "📌 Seleccionando base de datos...\n";
    $conexion->exec("USE autenticacion");
    echo "✅ Base de datos seleccionada\n\n";
    
    // Establecer charset
    echo "⚙️  Configurando charset...\n";
    $conexion->exec("SET NAMES utf8mb4");
    $conexion->exec("SET CHARACTER SET utf8mb4");
    echo "✅ Charset configurado\n\n";
    
    // Crear tabla usuarios
    echo "📋 Creando tabla 'usuarios'...\n";
    $conexion->exec("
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
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
    ");
    echo "✅ Tabla 'usuarios' creada\n";
    
    // Crear tabla sesiones
    echo "📋 Creando tabla 'sesiones'...\n";
    $conexion->exec("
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
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
    ");
    echo "✅ Tabla 'sesiones' creada\n";
    
    // Crear tabla remember_tokens
    echo "📋 Creando tabla 'remember_tokens'...\n";
    $conexion->exec("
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
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
    ");
    echo "✅ Tabla 'remember_tokens' creada\n";
    
    // Crear tabla auditoria_login
    echo "📋 Creando tabla 'auditoria_login'...\n";
    $conexion->exec("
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
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
    ");
    echo "✅ Tabla 'auditoria_login' creada\n\n";
    
    // Insertar usuarios de demo con caracteres especiales
    echo "👤 Insertando usuarios de demo...\n";
    
    $usuarios_demo = [
        [
            'nombre' => 'Demo User',
            'email' => 'demo@example.com',
            'contraseña' => password_hash('DemoPassword123', PASSWORD_BCRYPT, ['cost' => 12])
        ],
        [
            'nombre' => 'Anthony Saúl García',
            'email' => 'anthony@example.com',
            'contraseña' => password_hash('Password123!', PASSWORD_BCRYPT, ['cost' => 12])
        ],
        [
            'nombre' => 'María José López',
            'email' => 'maria@example.com',
            'contraseña' => password_hash('SecurePass456', PASSWORD_BCRYPT, ['cost' => 12])
        ],
        [
            'nombre' => 'José María Rodríguez',
            'email' => 'jose@example.com',
            'contraseña' => password_hash('MyPass789!', PASSWORD_BCRYPT, ['cost' => 12])
        ]
    ];
    
    $stmt = $conexion->prepare("
        INSERT INTO usuarios (nombre, email, contraseña) 
        VALUES (?, ?, ?)
    ");
    
    foreach ($usuarios_demo as $usuario) {
        $stmt->execute([
            $usuario['nombre'],
            $usuario['email'],
            $usuario['contraseña']
        ]);
        echo "  ✅ Usuario creado: {$usuario['nombre']} ({$usuario['email']})\n";
    }
    
    echo "\n=== ✅ Inicialización Completada ===\n";
    echo "\n📋 Credenciales de Demo:\n";
    echo "  Email: demo@example.com\n";
    echo "  Contraseña: DemoPassword123\n\n";
    
    echo "Otros usuarios de prueba con caracteres especiales:\n";
    echo "  Email: anthony@example.com (Anthony Saúl García)\n";
    echo "  Email: maria@example.com (María José López)\n";
    echo "  Email: jose@example.com (José María Rodríguez)\n";
    echo "\n";
    
} catch (PDOException $e) {
    echo "\n❌ Error de base de datos:\n";
    echo "Código: " . $e->getCode() . "\n";
    echo "Mensaje: " . $e->getMessage() . "\n";
    exit(1);
} catch (Exception $e) {
    echo "\n❌ Error:\n";
    echo "Mensaje: " . $e->getMessage() . "\n";
    exit(1);
}
?>
