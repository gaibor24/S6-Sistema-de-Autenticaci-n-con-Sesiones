<?php
/**
 * Página de Inicio
 */

require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../classes/Usuario.php';
require_once __DIR__ . '/../classes/Autenticacion.php';

// Inicializar sesión y validar cookie de recordarme
Autenticacion::inicializarSesion();

// Si no está autenticado, intentar validar cookie de recordarme
if (!Autenticacion::estaAutenticado() && isset($_COOKIE['remember_me'])) {
    Autenticacion::validarCookieRecuerdo();
}

$titulo = 'Inicio';
$autenticado = Autenticacion::estaAutenticado();
?>

<?php include __DIR__ . '/../templates/header.php'; ?>

<?php if ($autenticado): ?>
    <div class="hero">
        <h1>¡Bienvenido, <?= htmlspecialchars($_SESSION['nombre']) ?>!</h1>
        <p>Tu sesión está segura con autenticación de dos factores basada en sesiones y cookies.</p>
        <div>
            <a href="<?= APP_URL ?>/public/perfil.php" class="btn btn-primary">Ver Mi Perfil</a>
            <a href="<?= APP_URL ?>/admin/sesiones.php" class="btn btn-secondary">Gestionar Sesiones</a>
        </div>
    </div>

    <div class="grid">
        <div class="tarjeta">
            <div class="tarjeta-titulo">🛡️ Seguridad</div>
            <p>Tu cuenta está protegida con contraseñas hasheadas con bcrypt y sesiones seguras httponly.</p>
        </div>
        <div class="tarjeta">
            <div class="tarjeta-titulo">🍪 Cookies Seguras</div>
            <p>Las cookies se transmiten solo por HTTPS y no son accesibles desde JavaScript.</p>
        </div>
        <div class="tarjeta">
            <div class="tarjeta-titulo">📊 Auditoría</div>
            <p>Todos los intentos de login se registran con IP, navegador y resultado.</p>
        </div>
    </div>

<?php else: ?>
    <div class="hero">
        <h1>Sistema de Autenticación Seguro</h1>
        <p>Implementación completa de sesiones y cookies seguras en PHP 8</p>
        <div>
            <a href="<?= APP_URL ?>/public/login.php" class="btn" style="background: white; color: var(--color-primary); margin-right: 1rem;">Iniciar Sesión</a>
            <a href="<?= APP_URL ?>/public/registro.php" class="btn" style="background: rgba(255,255,255,0.2); color: white;">Registrarse</a>
        </div>
    </div>

    <div class="grid">
        <div class="tarjeta">
            <div class="tarjeta-titulo">✅ Registro Seguro</div>
            <p>Crea tu cuenta con validación de email y contraseña robusta. Contraseñas encriptadas con bcrypt.</p>
        </div>
        <div class="tarjeta">
            <div class="tarjeta-titulo">🔐 Login Protegido</div>
            <p>Inicia sesión con tu email y contraseña. Opción de "Recordarme" con cookies seguras.</p>
        </div>
        <div class="tarjeta">
            <div class="tarjeta-titulo">🛡️ Protección Total</div>
            <p>Sesiones seguras, cookies httponly, validación de IP y User-Agent, auditoría completa.</p>
        </div>
        <div class="tarjeta">
            <div class="tarjeta-titulo">👤 Perfil de Usuario</div>
            <p>Accede a tu perfil solo después de autenticarte. Gestiona tu información personal.</p>
        </div>
        <div class="tarjeta">
            <div class="tarjeta-titulo">⚙️ Sesiones Activas</div>
            <p>Visualiza y cierra todas tus sesiones activas desde cualquier dispositivo.</p>
        </div>
        <div class="tarjeta">
            <div class="tarjeta-titulo">📋 Auditoría</div>
            <p>Historial completo de intentos de login con IP, navegador y hora exacta.</p>
        </div>
    </div>

    <div class="contenedor mt-4">
        <h2 style="text-align: center; margin-bottom: 2rem;">Características Implementadas</h2>
        <ul style="list-style: none; padding-left: 0;">
            <li style="padding: 0.5rem 0;"><strong>✓</strong> Registro de usuarios con validación de email</li>
            <li style="padding: 0.5rem 0;"><strong>✓</strong> Login con "Recordarme" (cookies seguras)</li>
            <li style="padding: 0.5rem 0;"><strong>✓</strong> Contraseñas hasheadas con bcrypt (costo 12)</li>
            <li style="padding: 0.5rem 0;"><strong>✓</strong> Sesiones con regeneración de ID</li>
            <li style="padding: 0.5rem 0;"><strong>✓</strong> Cookies httponly y secure</li>
            <li style="padding: 0.5rem 0;"><strong>✓</strong> Validación de IP y User-Agent</li>
            <li style="padding: 0.5rem 0;"><strong>✓</strong> Panel de sesiones activas</li>
            <li style="padding: 0.5rem 0;"><strong>✓</strong> Auditoría de logins con IP</li>
            <li style="padding: 0.5rem 0;"><strong>✓</strong> Logout con limpieza de cookies</li>
            <li style="padding: 0.5rem 0;"><strong>✓</strong> Perfil de usuario protegido</li>
        </ul>
    </div>

<?php endif; ?>

<?php include __DIR__ . '/../templates/footer.php'; ?>
