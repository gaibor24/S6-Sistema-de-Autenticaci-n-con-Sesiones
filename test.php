<?php
/**
 * Prueba Rápida del Sistema de Autenticación
 * Verifica que todos los componentes funcionan correctamente
 * 
 * Acceso: http://localhost/S6 Sistema de Autenticación.../inicio/test.php
 */

require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/classes/Usuario.php';
require_once __DIR__ . '/classes/Autenticacion.php';

// Inicializar sesión
Autenticacion::inicializarSesion();

// Colectar resultados de tests
$tests = [];
$totalPasados = 0;
$totalFallidos = 0;

function ejecutarTest($nombre, $condicion, $mensaje = '') {
    global $tests, $totalPasados, $totalFallidos;
    
    if ($condicion) {
        $tests[] = [
            'nombre' => $nombre,
            'resultado' => 'PASADO',
            'mensaje' => $mensaje
        ];
        $totalPasados++;
    } else {
        $tests[] = [
            'nombre' => $nombre,
            'resultado' => 'FALLIDO',
            'mensaje' => $mensaje
        ];
        $totalFallidos++;
    }
}

?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Test Rápido - Sistema de Autenticación</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            background: #f5f5f5;
            padding: 20px;
        }
        .container {
            max-width: 900px;
            margin: 0 auto;
            background: white;
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        h1 { color: #2563eb; text-align: center; margin-bottom: 30px; }
        h2 { color: #374151; margin-top: 30px; margin-bottom: 15px; border-bottom: 2px solid #e5e7eb; padding-bottom: 10px; }
        .test { padding: 15px; margin: 10px 0; border-radius: 6px; border-left: 4px solid; }
        .test.pasado {
            background: #f0fdf4;
            border-left-color: #10b981;
            color: #166534;
        }
        .test.fallido {
            background: #fef2f2;
            border-left-color: #dc2626;
            color: #991b1b;
        }
        .test strong { margin-right: 10px; }
        .test small { display: block; margin-top: 5px; opacity: 0.8; }
        .resumen {
            background: #f0f4ff;
            padding: 20px;
            border-radius: 6px;
            margin: 20px 0;
            border-left: 4px solid #2563eb;
        }
        .resumen p { margin: 10px 0; }
        .numero { font-weight: bold; color: #2563eb; }
        .codigo {
            background: #f5f5f5;
            padding: 15px;
            border-radius: 6px;
            font-family: 'Courier New', monospace;
            font-size: 12px;
            overflow-x: auto;
            margin: 10px 0;
        }
        .footer { text-align: center; margin-top: 30px; padding-top: 20px; border-top: 1px solid #e5e7eb; color: #666; }
    </style>
</head>
<body>
    <div class="container">
        <h1>🧪 Test Rápido - Sistema de Autenticación PHP 8</h1>

        <?php
        // TEST 1: Verificar configuración
        ejecutarTest(
            'Configuración cargada correctamente',
            defined('APP_NAME') && defined('DB_HOST'),
            'APP_NAME: ' . (defined('APP_NAME') ? APP_NAME : 'No definido')
        );

        // TEST 2: Verificar conexión a BD
        try {
            $db = Database::obtener();
            $conexion = $db->getConexion();
            ejecutarTest(
                'Conexión a base de datos',
                $conexion !== null,
                'Conexión PDO establecida exitosamente'
            );
        } catch (Exception $e) {
            ejecutarTest('Conexión a base de datos', false, 'Error: ' . $e->getMessage());
        }

        // TEST 3: Verificar existencia de tablas
        try {
            $db = Database::obtener();
            $tablas = ['usuarios', 'sesiones', 'remember_tokens', 'auditoria_login'];
            $todasExisten = true;
            
            foreach ($tablas as $tabla) {
                $result = $db->ejecutar("SHOW TABLES LIKE '$tabla'");
                if ($result->rowCount() === 0) {
                    $todasExisten = false;
                    break;
                }
            }
            
            if ($todasExisten) {
                ejecutarTest(
                    'Tablas de base de datos',
                    true,
                    'Todas las 4 tablas existen: usuarios, sesiones, remember_tokens, auditoria_login'
                );
            } else {
                ejecutarTest(
                    'Tablas de base de datos',
                    false,
                    'Algunas tablas no existen. Ejecuta install.php primero.'
                );
            }
        } catch (Exception $e) {
            ejecutarTest('Tablas de base de datos', false, 'Error: ' . $e->getMessage());
        }

        // TEST 4: Verificar clase Usuario
        ejecutarTest(
            'Clase Usuario disponible',
            class_exists('Usuario'),
            'La clase Usuario está correctamente definida'
        );

        // TEST 5: Verificar clase Autenticacion
        ejecutarTest(
            'Clase Autenticacion disponible',
            class_exists('Autenticacion'),
            'La clase Autenticacion está correctamente definida'
        );

        // TEST 6: Validación de email
        ejecutarTest(
            'Validación de email',
            Usuario::validarEmail('test@example.com') && !Usuario::validarEmail('invalido'),
            'Email válido: test@example.com ✓ | Email inválido: invalido ✓'
        );

        // TEST 7: Validación de contraseña
        ejecutarTest(
            'Validación de contraseña',
            Usuario::validarContraseña('TestPass123') && !Usuario::validarContraseña('123'),
            'Contraseña "TestPass123" válida ✓ | Contraseña "123" inválida ✓'
        );

        // TEST 8: Sesión inicializada
        ejecutarTest(
            'Sesión PHP inicializada',
            session_status() === PHP_SESSION_ACTIVE,
            'Session ID: ' . substr(session_id(), 0, 20) . '...'
        );

        // TEST 9: Verificar headers de seguridad (simulado)
        ejecutarTest(
            'Configuración de seguridad',
            defined('COOKIE_HTTPONLY') && COOKIE_HTTPONLY === true,
            'HttpOnly: true | Secure: ' . (COOKIE_SECURE ? 'true' : 'false') . ' | SameSite: ' . COOKIE_SAMESITE
        );

        // TEST 10: Verificar logs
        if (!is_dir(__DIR__ . '/logs')) {
            mkdir(__DIR__ . '/logs', 0755, true);
        }
        ejecutarTest(
            'Directorio de logs',
            is_dir(__DIR__ . '/logs') && is_writable(__DIR__ . '/logs'),
            'Carpeta logs/ existe y es escribible'
        );

        // TEST 11: Archivo .htaccess (si está disponible)
        ejecutarTest(
            'Archivos de configuración',
            file_exists(__DIR__ . '/config/config.php') && file_exists(__DIR__ . '/config/database.php'),
            'config/config.php ✓ | config/database.php ✓'
        );

        // TEST 12: Archivos de clases
        ejecutarTest(
            'Clases PHP disponibles',
            file_exists(__DIR__ . '/classes/Usuario.php') && file_exists(__DIR__ . '/classes/Autenticacion.php'),
            'classes/Usuario.php ✓ | classes/Autenticacion.php ✓'
        );

        ?>

        <!-- Mostrar resultados -->
        <div class="resumen">
            <h2>📊 Resumen de Tests</h2>
            <p>
                <span class="numero"><?= $totalPasados ?></span> test(s) pasados ✓
            </p>
            <p>
                <span class="numero" style="color: #dc2626;"><?= $totalFallidos ?></span> test(s) fallidos ✗
            </p>
            <p>
                <strong>Total:</strong> <span class="numero"><?= $totalPasados + $totalFallidos ?></span> test(s)
            </p>
            <p style="margin-top: 15px;">
                <?php if ($totalFallidos === 0): ?>
                    <strong style="color: #10b981;">✓ ¡Todos los tests pasaron! El sistema está listo para usar.</strong>
                <?php else: ?>
                    <strong style="color: #dc2626;">⚠ Algunos tests fallaron. Revisa los detalles abajo.</strong>
                <?php endif; ?>
            </p>
        </div>

        <?php if ($totalFallidos > 0): ?>
            <div style="background: #fef3c7; padding: 15px; border-radius: 6px; margin: 20px 0; border-left: 4px solid #f59e0b;">
                <h3 style="color: #d97706; margin-bottom: 10px;">⚠ Acciones Recomendadas:</h3>
                <ol style="padding-left: 20px; color: #92400e;">
                    <li>Si "Tablas de base de datos" falló, ejecuta <strong>/install.php</strong></li>
                    <li>Si "Conexión a base de datos" falló, revisa <strong>config/config.php</strong></li>
                    <li>Si "Directorio de logs" falló, crea la carpeta <strong>/logs</strong> manualmente</li>
                    <li>Asegúrate que MySQL y Apache están corriendo</li>
                </ol>
            </div>
        <?php endif; ?>

        <h2>📋 Detalle de Tests</h2>
        <?php foreach ($tests as $test): ?>
            <div class="test <?= $test['resultado'] === 'PASADO' ? 'pasado' : 'fallido' ?>">
                <strong><?= $test['resultado'] === 'PASADO' ? '✓' : '✗' ?> <?= htmlspecialchars($test['nombre']) ?></strong>
                <?php if ($test['mensaje']): ?>
                    <small><?= htmlspecialchars($test['mensaje']) ?></small>
                <?php endif; ?>
            </div>
        <?php endforeach; ?>

        <h2>🚀 Próximos Pasos</h2>
        <div style="padding: 15px; background: #f0f4ff; border-radius: 6px; margin: 10px 0;">
            <p><strong>1. Si todos los tests pasaron:</strong></p>
            <ul style="padding-left: 20px; margin: 10px 0;">
                <li>Accede a <a href="public/index.php">public/index.php</a> para ver la página de inicio</li>
                <li>Crea un usuario nuevo o usa demo@example.com (si ya ejecutaste install.php)</li>
                <li>Prueba todas las funcionalidades del sistema</li>
                <li>Lee <a href="README.md">README.md</a> para documentación completa</li>
            </ul>
        </div>

        <div style="padding: 15px; background: #f0fdf4; border-radius: 6px; margin: 10px 0;">
            <p><strong>2. Si algunos tests fallaron:</strong></p>
            <ul style="padding-left: 20px; margin: 10px 0;">
                <li>Revisa los errores mostrados arriba</li>
                <li>Ejecuta <a href="install.php">install.php</a> para crear la BD</li>
                <li>Verifica la configuración en config/config.php</li>
                <li>Asegúrate que MySQL está corriendo (phpMyAdmin)</li>
            </ul>
        </div>

        <div class="footer">
            <p>📚 Documentación: <a href="INDEX.html">INDEX.html</a> | <a href="README.md">README.md</a> | <a href="FLUJO.html">FLUJO.html</a> | <a href="TESTS.html">TESTS.html</a></p>
            <p>Versión 1.0.0 | Febrero 2026</p>
        </div>
    </div>
</body>
</html>
