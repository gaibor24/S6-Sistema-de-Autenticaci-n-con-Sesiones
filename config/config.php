<?php
/**
 * Configuración global del sistema
 * PHP 8.0+
 */

// Configuración de BD
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'autenticacion');
define('DB_CHARSET', 'utf8mb4');

// Configuración de la aplicación
define('APP_NAME', 'Sistema de Autenticación Seguro');
define('APP_URL', 'http://localhost/S6%20Sistema%20de%20Autenticaci%C3%B3n%20con%20Sesiones%2C%20Cookies%20y%20Testing/inicio');
define('APP_PATH', __DIR__ . '/..');

// Configuración de sesiones
define('SESSION_NAME', 'AUTH_SESSION');
define('SESSION_LIFETIME', 3600); // 1 hora
define('REMEMBER_LIFETIME', 2592000); // 30 días en segundos

// Configuración de cookies seguras
define('COOKIE_SECURE', false); // true en producción con HTTPS
define('COOKIE_HTTPONLY', true);
define('COOKIE_SAMESITE', 'Lax');

// Configuración de contraseñas
define('PASSWORD_ALGORITHM', PASSWORD_BCRYPT);
define('PASSWORD_OPTIONS', array('cost' => 12));

// Zona horaria
date_default_timezone_set('America/Mexico_City');

// Error reporting - Development
error_reporting(E_ALL);
ini_set('display_errors', 1);
ini_set('log_errors', 1);
ini_set('error_log', APP_PATH . '/logs/error.log');

// Crear directorio de logs si no existe
if (!is_dir(APP_PATH . '/logs')) {
    mkdir(APP_PATH . '/logs', 0755, true);
}

// Headers de seguridad
header('X-Content-Type-Options: nosniff');
header('X-Frame-Options: SAMEORIGIN');
header('X-XSS-Protection: 1; mode=block');
header('Referrer-Policy: strict-origin-when-cross-origin');
?>
