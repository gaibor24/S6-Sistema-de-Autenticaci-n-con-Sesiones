<?php
/**
 * Script para inicializar la base de datos desde línea de comandos
 */

// PHP CLI: Modo CLI
if (php_sapi_name() !== 'cli') {
    die('Este script solo se puede ejecutar desde la línea de comandos');
}

// Configuración de BD
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'autenticacion');
define('DB_CHARSET', 'utf8mb4');

// Ruta de la aplicación
define('APP_PATH', __DIR__);

// Error reporting
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Incluir clases necesarias
require_once 'config/database.php';

try {
    echo "\n=== Inicializando Base de Datos ===\n\n";
    
    // Paso 1: Crear tablas
    echo "📦 Creando tablas de la base de datos...\n";
    Database::inicializar();
    echo "✅ Tablas creadas exitosamente\n\n";
    
    echo "\n=== Inicialización completada ===\n";
    echo "\nLas tablas se han creado con charset UTF-8MB4\n";
    echo "\n";
    
} catch (PDOException $e) {
    echo "❌ Error de base de datos: " . $e->getMessage() . "\n";
    exit(1);
} catch (Exception $e) {
    echo "❌ Error durante la inicialización: " . $e->getMessage() . "\n";
    exit(1);
}

?>

