<?php
/**
 * Script de prueba de conexión a BD
 */

// PHP CLI
if (php_sapi_name() !== 'cli') {
    die('Solo CLI');
}

define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'autenticacion');
define('DB_CHARSET', 'utf8mb4');

echo "Intentando conectar a BD...\n";

try {
    $dsn = 'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=' . DB_CHARSET;
    
    $conexion = new PDO(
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
    
    echo "✅ Conectado exitosamente\n";
    
    // Prueba simple
    echo "Ejecutando SET NAMES utf8mb4...\n";
    $conexion->exec("SET NAMES utf8mb4");
    echo "✅ SET NAMES ejecutado\n";
    
    // Prueba de DROP
    echo "Eliminando tabla de prueba...\n";
    $conexion->exec("DROP TABLE IF EXISTS test_charset");
    echo "✅ DROP TABLE ejecutado\n";
    
    // Prueba de CREATE
    echo "Creando tabla de prueba...\n";
    $conexion->exec("
        CREATE TABLE test_charset (
            id INT PRIMARY KEY AUTO_INCREMENT,
            nombre VARCHAR(100),
            nota VARCHAR(255)
        ) DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
    ");
    echo "✅ CREATE TABLE ejecutado\n";
    
    // Prueba de INSERT con caracteres especiales
    echo "Insertando datos con caracteres especiales...\n";
    $stmt = $conexion->prepare("INSERT INTO test_charset (nombre, nota) VALUES (?, ?)");
    $stmt->execute(['María José García', 'Prueba con ñ, á, é, í, ó, ú']);
    echo "✅ INSERT ejecutado\n";
    
    // Verificar datos
    echo "Leyendo datos...\n";
    $result = $conexion->query("SELECT * FROM test_charset");
    $datos = $result->fetch();
    echo "Nombre: " . $datos['nombre'] . "\n";
    echo "Nota: " . $datos['nota'] . "\n";
    echo "✅ Lectura exitosa\n";
    
    // Limpiar
    echo "Eliminando tabla de prueba...\n";
    $conexion->exec("DROP TABLE test_charset");
    echo "✅ OK\n";
    
} catch (PDOException $e) {
    echo "❌ Error: " . $e->getMessage() . "\n";
}
?>
