<?php
/**
 * Página de Login
 */

require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../classes/Usuario.php';
require_once __DIR__ . '/../classes/Autenticacion.php';

Autenticacion::inicializarSesion();

// Si ya está autenticado, redirigir
if (Autenticacion::estaAutenticado()) {
    header('Location: ' . APP_URL . '/public/perfil.php');
    exit;
}

// Inicializar BD si es necesario
try {
    Database::inicializar();
} catch (Exception $e) {
    // La BD ya existe, continuar
}

$errores = [];
$email = '';

// Procesar formulario
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = $_POST['email'] ?? '';
    $contraseña = $_POST['contraseña'] ?? '';
    $recordarme = isset($_POST['recordarme']);

    // Validar campos
    if (empty($email)) {
        $errores['email'] = 'El email es requerido';
    } else {
        $email = strtolower(trim($email));
    }

    if (empty($contraseña)) {
        $errores['contraseña'] = 'La contraseña es requerida';
    }

    // Intentar login
    if (empty($errores)) {
        if (Autenticacion::login($email, $contraseña, $recordarme)) {
            header('Location: ' . APP_URL . '/public/perfil.php');
            exit;
        } else {
            $errores['general'] = $_SESSION['error'] ?? 'Error al iniciar sesión';
            unset($_SESSION['error']);
        }
    }
}

$titulo = 'Iniciar Sesión';
?>

<?php include __DIR__ . '/../templates/header.php'; ?>

<div class="contenedor">
    <h2 style="text-align: center; margin-bottom: 2rem;">Iniciar Sesión</h2>

    <?php if (!empty($errores['general'])): ?>
        <div class="alerta alerta-error">
            <strong>Error:</strong> <?= htmlspecialchars($errores['general']) ?>
        </div>
    <?php endif; ?>

    <form method="POST" class="formulario">
        <div class="grupo-formulario <?= isset($errores['email']) ? 'error' : '' ?>">
            <label for="email">Email *</label>
            <input type="email" id="email" name="email" value="<?= htmlspecialchars($email) ?>" required autofocus>
            <?php if (isset($errores['email'])): ?>
                <span class="error-mensaje"><?= htmlspecialchars($errores['email']) ?></span>
            <?php endif; ?>
        </div>

        <div class="grupo-formulario <?= isset($errores['contraseña']) ? 'error' : '' ?>">
            <label for="contraseña">Contraseña *</label>
            <input type="password" id="contraseña" name="contraseña" required>
            <?php if (isset($errores['contraseña'])): ?>
                <span class="error-mensaje"><?= htmlspecialchars($errores['contraseña']) ?></span>
            <?php endif; ?>
        </div>

        <label class="checkbox-container">
            <input type="checkbox" name="recordarme" id="recordarme">
            <span>Recordarme en este dispositivo</span>
        </label>
        <small style="color: #6b7280; display: block; margin-top: -1rem; margin-bottom: 1rem;">
            Esta opción crea una cookie segura válida por 30 días
        </small>

        <button type="submit" class="btn btn-primary" style="width: 100%; padding: 1rem;">Iniciar Sesión</button>
    </form>

    <div class="enlace-secundario">
        ¿No tienes cuenta? <a href="<?= APP_URL ?>/public/registro.php">Registrate aquí</a>
    </div>
</div>

<div class="contenedor mt-3">
    <div style="background: #f3f4f6; padding: 1rem; border-radius: 4px;">
        <h3>Credenciales de Prueba (si existen)</h3>
        <p><strong>Email:</strong> demo@example.com</p>
        <p><strong>Contraseña:</strong> DemoPassword123</p>
        <p style="font-size: 0.875rem; color: #6b7280; margin-top: 1rem;">
            Puedes crear tu propia cuenta usando el formulario de registro.
        </p>
    </div>
</div>

<?php include __DIR__ . '/../templates/footer.php'; ?>
