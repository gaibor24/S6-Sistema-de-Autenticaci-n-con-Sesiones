<?php
/**
 * Página de Perfil de Usuario
 * Solo accesible para usuarios autenticados
 */

require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../classes/Usuario.php';
require_once __DIR__ . '/../classes/Autenticacion.php';

Autenticacion::inicializarSesion();

// Verificar autenticación
if (!Autenticacion::estaAutenticado()) {
    header('Location: ' . APP_URL . '/public/login.php');
    exit;
}

// Obtener usuario
$usuario = Usuario::obtenerPorId($_SESSION['usuario_id']);
if (!$usuario) {
    Autenticacion::logout();
    header('Location: ' . APP_URL . '/public/login.php');
    exit;
}

$errores = [];
$exito = false;
$accion = $_GET['accion'] ?? '';

// Procesar cambio de contraseña
if ($_SERVER['REQUEST_METHOD'] === 'POST' && $accion === 'cambiar_contraseña') {
    $contraseña_actual = $_POST['contraseña_actual'] ?? '';
    $contraseña_nueva = $_POST['contraseña_nueva'] ?? '';
    $confirmar = $_POST['confirmar'] ?? '';

    if (empty($contraseña_actual)) {
        $errores['contraseña_actual'] = 'La contraseña actual es requerida';
    }

    if (empty($contraseña_nueva)) {
        $errores['contraseña_nueva'] = 'La nueva contraseña es requerida';
    } elseif (!Usuario::validarContraseña($contraseña_nueva)) {
        $errores['contraseña_nueva'] = 'La contraseña debe tener al menos 8 caracteres';
    }

    if (empty($confirmar)) {
        $errores['confirmar'] = 'Debes confirmar la nueva contraseña';
    } elseif ($contraseña_nueva !== $confirmar) {
        $errores['confirmar'] = 'Las contraseñas no coinciden';
    }

    if (empty($errores)) {
        if ($usuario->cambiarContraseña($contraseña_actual, $contraseña_nueva)) {
            $exito = true;
        } else {
            $errores['general'] = $_SESSION['error'] ?? 'Error al cambiar contraseña';
            unset($_SESSION['error']);
        }
    }
}

$titulo = 'Mi Perfil';
?>

<?php include __DIR__ . '/../templates/header.php'; ?>

<div style="max-width: 800px; margin: 0 auto;">
    <div class="tarjeta">
        <div class="tarjeta-titulo">👤 Mi Perfil</div>
        <div style="margin: 2rem 0;">
            <div class="grupo-formulario">
                <label>Email</label>
                <div style="padding: 0.75rem; background: #f3f4f6; border-radius: 4px;">
                    <?= htmlspecialchars($usuario->getEmail()) ?>
                </div>
            </div>

            <div class="grupo-formulario mt-2">
                <label>Nombre</label>
                <div style="padding: 0.75rem; background: #f3f4f6; border-radius: 4px;">
                    <?= htmlspecialchars($usuario->getNombre()) ?>
                </div>
            </div>

            <div class="grupo-formulario mt-2">
                <label>Miembro desde</label>
                <div style="padding: 0.75rem; background: #f3f4f6; border-radius: 4px;">
                    <?= date('d/m/Y H:i', strtotime($usuario->getFechaRegistro())) ?>
                </div>
            </div>
        </div>
    </div>

    <?php if ($accion === 'cambiar_contraseña'): ?>
        <div class="tarjeta mt-3">
            <div class="tarjeta-titulo">🔐 Cambiar Contraseña</div>

            <?php if ($exito): ?>
                <div class="alerta alerta-exito">
                    Tu contraseña ha sido actualizada correctamente.
                </div>
            <?php endif; ?>

            <?php if (!empty($errores['general'])): ?>
                <div class="alerta alerta-error">
                    <?= htmlspecialchars($errores['general']) ?>
                </div>
            <?php endif; ?>

            <form method="POST" class="formulario">
                <div class="grupo-formulario <?= isset($errores['contraseña_actual']) ? 'error' : '' ?>">
                    <label for="contraseña_actual">Contraseña Actual *</label>
                    <input type="password" id="contraseña_actual" name="contraseña_actual" required>
                    <?php if (isset($errores['contraseña_actual'])): ?>
                        <span class="error-mensaje"><?= htmlspecialchars($errores['contraseña_actual']) ?></span>
                    <?php endif; ?>
                </div>

                <div class="grupo-formulario <?= isset($errores['contraseña_nueva']) ? 'error' : '' ?>">
                    <label for="contraseña_nueva">Nueva Contraseña *</label>
                    <input type="password" id="contraseña_nueva" name="contraseña_nueva" required>
                    <small style="color: #6b7280;">Mínimo 8 caracteres</small>
                    <?php if (isset($errores['contraseña_nueva'])): ?>
                        <span class="error-mensaje"><?= htmlspecialchars($errores['contraseña_nueva']) ?></span>
                    <?php endif; ?>
                </div>

                <div class="grupo-formulario <?= isset($errores['confirmar']) ? 'error' : '' ?>">
                    <label for="confirmar">Confirmar Nueva Contraseña *</label>
                    <input type="password" id="confirmar" name="confirmar" required>
                    <?php if (isset($errores['confirmar'])): ?>
                        <span class="error-mensaje"><?= htmlspecialchars($errores['confirmar']) ?></span>
                    <?php endif; ?>
                </div>

                <div class="btn-grupo">
                    <button type="submit" class="btn btn-primary">Actualizar Contraseña</button>
                    <a href="<?= APP_URL ?>/public/perfil.php" class="btn" style="background: #f3f4f6; color: var(--color-text);">Cancelar</a>
                </div>
            </form>
        </div>
    <?php else: ?>
        <div class="btn-grupo mt-3">
            <a href="<?= APP_URL ?>/public/perfil.php?accion=cambiar_contraseña" class="btn btn-secondary">Cambiar Contraseña</a>
            <a href="<?= APP_URL ?>/admin/sesiones.php" class="btn btn-primary">Ver Sesiones Activas</a>
        </div>
    <?php endif; ?>

    <div class="tarjeta mt-3">
        <div class="tarjeta-titulo">ℹ️ Información de Seguridad</div>
        <ul style="list-style: none; padding: 0;">
            <li style="padding: 0.5rem 0; border-bottom: 1px solid #e5e7eb;">
                <strong>Sesión ID:</strong> <?= substr(session_id(), 0, 20) ?>...
            </li>
            <li style="padding: 0.5rem 0; border-bottom: 1px solid #e5e7eb;">
                <strong>Tu IP:</strong> <?= htmlspecialchars($_SERVER['REMOTE_ADDR']) ?>
            </li>
            <li style="padding: 0.5rem 0;">
                <strong>User-Agent:</strong> <?= htmlspecialchars(substr($_SERVER['HTTP_USER_AGENT'], 0, 50)) ?>...
            </li>
        </ul>
    </div>
</div>

<?php include __DIR__ . '/../templates/footer.php'; ?>
