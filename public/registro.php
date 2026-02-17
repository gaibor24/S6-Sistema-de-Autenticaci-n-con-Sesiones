<?php
/**
 * Página de Registro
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

$errores = [];
$exito = false;
$nombre = $email = '';

// Procesar formulario
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre = $_POST['nombre'] ?? '';
    $email = $_POST['email'] ?? '';
    $contraseña = $_POST['contraseña'] ?? '';
    $confirmar = $_POST['confirmar'] ?? '';

    // Validar datos
    if (empty($nombre)) {
        $errores['nombre'] = 'El nombre es requerido';
    } elseif (strlen($nombre) < 3) {
        $errores['nombre'] = 'El nombre debe tener al menos 3 caracteres';
    }

    if (empty($email)) {
        $errores['email'] = 'El email es requerido';
    } elseif (!Usuario::validarEmail($email)) {
        $errores['email'] = 'El email no es válido';
    }

    if (empty($contraseña)) {
        $errores['contraseña'] = 'La contraseña es requerida';
    } elseif (!Usuario::validarContraseña($contraseña)) {
        $errores['contraseña'] = 'La contraseña debe tener al menos 8 caracteres';
    }

    if (empty($confirmar)) {
        $errores['confirmar'] = 'Debes confirmar la contraseña';
    } elseif ($contraseña !== $confirmar) {
        $errores['confirmar'] = 'Las contraseñas no coinciden';
    }

    // Si no hay errores, registrar usuario
    if (empty($errores)) {
        if (Usuario::registrar($nombre, $email, $contraseña)) {
            $exito = true;
            $nombre = $email = '';
        } else {
            $errores['general'] = $_SESSION['error'] ?? 'Error al registrar usuario';
            unset($_SESSION['error']);
        }
    }
}

$titulo = 'Registro';
?>

<?php include __DIR__ . '/../templates/header.php'; ?>

<div class="contenedor">
    <h2 style="text-align: center; margin-bottom: 2rem;">Crear Nuevo Usuario</h2>

    <?php if ($exito): ?>
        <div class="alerta alerta-exito">
            <strong>¡Registro exitoso!</strong> Tu cuenta ha sido creada. 
            <a href="<?= APP_URL ?>/public/login.php">Inicia sesión aquí</a>
        </div>
    <?php endif; ?>

    <?php if (!empty($errores['general'])): ?>
        <div class="alerta alerta-error">
            <strong>Error:</strong> <?= htmlspecialchars($errores['general']) ?>
        </div>
    <?php endif; ?>

    <form method="POST" class="formulario">
        <div class="grupo-formulario <?= isset($errores['nombre']) ? 'error' : '' ?>">
            <label for="nombre">Nombre Completo *</label>
            <input type="text" id="nombre" name="nombre" value="<?= htmlspecialchars($nombre) ?>" required>
            <?php if (isset($errores['nombre'])): ?>
                <span class="error-mensaje"><?= htmlspecialchars($errores['nombre']) ?></span>
            <?php endif; ?>
        </div>

        <div class="grupo-formulario <?= isset($errores['email']) ? 'error' : '' ?>">
            <label for="email">Email *</label>
            <input type="email" id="email" name="email" value="<?= htmlspecialchars($email) ?>" required>
            <?php if (isset($errores['email'])): ?>
                <span class="error-mensaje"><?= htmlspecialchars($errores['email']) ?></span>
            <?php endif; ?>
        </div>

        <div class="grupo-formulario <?= isset($errores['contraseña']) ? 'error' : '' ?>">
            <label for="contraseña">Contraseña *</label>
            <input type="password" id="contraseña" name="contraseña" required>
            <small style="color: #6b7280;">Mínimo 8 caracteres, se recomienda usar mayúsculas, números y símbolos</small>
            <?php if (isset($errores['contraseña'])): ?>
                <span class="error-mensaje"><?= htmlspecialchars($errores['contraseña']) ?></span>
            <?php endif; ?>
        </div>

        <div class="grupo-formulario <?= isset($errores['confirmar']) ? 'error' : '' ?>">
            <label for="confirmar">Confirmar Contraseña *</label>
            <input type="password" id="confirmar" name="confirmar" required>
            <?php if (isset($errores['confirmar'])): ?>
                <span class="error-mensaje"><?= htmlspecialchars($errores['confirmar']) ?></span>
            <?php endif; ?>
        </div>

        <button type="submit" class="btn btn-primary" style="width: 100%; padding: 1rem;">Registrarse</button>
    </form>

    <div class="enlace-secundario">
        ¿Ya tienes cuenta? <a href="<?= APP_URL ?>/public/login.php">Inicia sesión</a>
    </div>
</div>

<?php include __DIR__ . '/../templates/footer.php'; ?>
