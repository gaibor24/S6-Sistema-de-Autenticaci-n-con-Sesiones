
<!-- Página de instalación y configuración -->

<?php
/**
 * Inicializar Base de Datos
 * Accede a: http://localhost/S6 Sistema de Autenticación.../inicio/install.php
 */

require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/config/database.php';

$instancia = Database::obtener();
$mensaje = '';
$error = '';

// Inicializar BD si POST
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['inicializar'])) {
    try {
        Database::inicializar();
        $mensaje = '✓ Base de datos inicializada correctamente. Las tablas han sido creadas.';
        
        // Crear usuario de demo
        $instancia->ejecutar(
            "INSERT IGNORE INTO usuarios (nombre, email, contraseña) VALUES (:nombre, :email, :contraseña)",
            [
                ':nombre' => 'Usuario Demo',
                ':email' => 'demo@example.com',
                ':contraseña' => password_hash('DemoPassword123', PASSWORD_BCRYPT, ['cost' => 12])
            ]
        );
        
        $mensaje .= ' Usuario demo creado: demo@example.com / DemoPassword123';
        
    } catch (Exception $e) {
        $error = 'Error: ' . $e->getMessage();
    }
}

// Verificar estado de las tablas
$tablasExisten = false;
try {
    $result = $instancia->ejecutar("SHOW TABLES LIKE 'usuarios'");
    $tablasExisten = $result->rowCount() > 0;
} catch (Exception $e) {
    $error = 'No se puede conectar a la BD: ' . $e->getMessage();
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Instalación - <?= APP_NAME ?></title>
    <link rel="stylesheet" href="<?= APP_URL ?>/css/style.css">
    <style>
        .install-container {
            max-width: 600px;
            margin: 50px auto;
            padding: 40px;
            background: white;
            border-radius: 8px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }
        .herramientas {
            background: #f3f4f6;
            padding: 20px;
            border-radius: 4px;
            margin-top: 30px;
        }
        .prerequisitos {
            background: #e0f2fe;
            padding: 15px;
            border-radius: 4px;
            margin: 20px 0;
            border-left: 4px solid #0ea5e9;
        }
    </style>
</head>
<body>
    <div class="install-container">
        <h1 style="text-align: center; color: #2563eb;">🔐 <?= APP_NAME ?></h1>
        <h2 style="text-align: center; font-size: 1.5rem;">Inicialización del Sistema</h2>

        <?php if ($mensaje): ?>
            <div class="alerta alerta-exito">
                <?= $mensaje ?>
            </div>
        <?php endif; ?>

        <?php if ($error): ?>
            <div class="alerta alerta-error">
                <?= $error ?>
            </div>
        <?php endif; ?>

        <div class="prerequisitos">
            <h3>Requisitos Previos</h3>
            <ul style="margin: 10px 0; padding-left: 20px;">
                <li>✓ PHP 8.0 o superior</li>
                <li>✓ MySQL 5.7 o superior</li>
                <li>✓ Extensión PDO MySQL</li>
                <li>✓ XAMPP configurado correctamente</li>
            </ul>
        </div>

        <h3>Estado de la Base de Datos</h3>
        <?php if ($tablasExisten): ?>
            <div class="alerta alerta-exito">
                <strong>✓ Base de datos ya está inicializada</strong>
                <p>Las tablas ya existen en la base de datos "<?= DB_NAME ?>"</p>
            </div>
        <?php else: ?>
            <div class="alerta alerta-advertencia">
                <strong>⚠ Base de datos no inicializada</strong>
                <p>Las tablas aún no existen. Haz clic en el botón para crearlas.</p>
            </div>
        <?php endif; ?>

        <form method="POST" style="margin-top: 30px;">
            <button type="submit" name="inicializar" class="btn btn-primary" style="width: 100%; padding: 12px; font-size: 1.1rem;">
                Inicializar Base de Datos
            </button>
        </form>

        <div class="herramientas">
            <h3>Próximos Pasos</h3>
            <ol style="margin: 10px 0; padding-left: 20px;">
                <li>Hacer clic en "Inicializar Base de Datos"</li>
                <li>Ir a <a href="<?= APP_URL ?>/public/index.php">Página de Inicio</a></li>
                <li>Registrarse o usar las credenciales de demo</li>
                <li>Explorar todas las funcionalidades del sistema</li>
            </ol>
        </div>

        <div style="background: #f0fdf4; padding: 20px; border-radius: 4px; margin-top: 30px; border-left: 4px solid #22c55e;">
            <h3>Credenciales de Demo</h3>
            <p><strong>Email:</strong> demo@example.com</p>
            <p><strong>Contraseña:</strong> DemoPassword123</p>
            <p style="font-size: 0.9rem; color: #666; margin-top: 10px;">
                Solo estarán disponibles después de inicializar la BD
            </p>
        </div>

        <div style="margin-top: 40px; padding-top: 20px; border-top: 1px solid #e5e7eb;">
            <a href="<?= APP_URL ?>/public/index.php" class="btn btn-secondary" style="width: 100%; text-align: center; padding: 10px;">
                Ir a la Página Principal
            </a>
        </div>
    </div>
</body>
</html>
