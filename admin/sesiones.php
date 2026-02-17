<?php
/**
 * Panel de Administración de Sesiones Activas
 * Solo accesible para usuarios autenticados
 */

require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../classes/Autenticacion.php';

Autenticacion::inicializarSesion();

// Verificar autenticación
if (!Autenticacion::estaAutenticado()) {
    header('Location: ' . APP_URL . '/public/login.php');
    exit;
}

$db = Database::obtener();
$usuarioId = $_SESSION['usuario_id'];
$mensaje = '';

// Procesar cierre de sesión
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['cerrar_sesion'])) {
    $sesionId = intval($_POST['sesion_id'] ?? 0);
    
    if ($sesionId > 0) {
        if (Autenticacion::cerrarSesion($sesionId)) {
            $mensaje = 'Sesión cerrada exitosamente';
        } else {
            $mensaje = 'Error al cerrar la sesión';
        }
    }
}

// Obtener sesiones activas
$sesiones = Autenticacion::obtenerSesionesActivas($usuarioId);

// Obtener auditoría de login
$auditoria = $db->obtenerTodos(
    "SELECT usuario_id, email, ip_address, user_agent, exitoso, fecha, razon 
     FROM auditoria_login 
     WHERE usuario_id = :usuario_id
     ORDER BY fecha DESC
     LIMIT 20",
    [':usuario_id' => $usuarioId]
);

$titulo = 'Sesiones Activas';
?>

<?php include __DIR__ . '/../templates/header.php'; ?>

<div style="max-width: 1000px; margin: 0 auto;">
    <?php if ($mensaje): ?>
        <div class="alerta alerta-info">
            <?= htmlspecialchars($mensaje) ?>
        </div>
    <?php endif; ?>

    <div class="tarjeta">
        <div class="tarjeta-titulo">⚙️ Sesiones Activas</div>
        <div class="tarjeta-subtitulo">Manage your active sessions across devices</div>

        <?php if (empty($sesiones)): ?>
            <p style="text-align: center; padding: 2rem;">No hay sesiones activas</p>
        <?php else: ?>
            <div style="overflow-x: auto;">
                <table class="tabla">
                    <thead>
                        <tr>
                            <th>Dispositivo/IP</th>
                            <th>Navegador</th>
                            <th>Inicio</th>
                            <th>Última Actividad</th>
                            <th>Acción</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($sesiones as $sesion): ?>
                            <tr>
                                <td>
                                    <?= htmlspecialchars($sesion['ip_address']) ?>
                                    <?php if ($sesion['session_id'] === session_id()): ?>
                                        <span class="badge badge-activa" style="margin-left: 0.5rem;">Esta sesión</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <?php 
                                        $ua = $sesion['user_agent'];
                                        if (strpos($ua, 'Chrome') !== false) {
                                            echo '🌐 Chrome';
                                        } elseif (strpos($ua, 'Firefox') !== false) {
                                            echo '🦊 Firefox';
                                        } elseif (strpos($ua, 'Safari') !== false) {
                                            echo '🧭 Safari';
                                        } elseif (strpos($ua, 'Edge') !== false) {
                                            echo '📘 Edge';
                                        } else {
                                            echo htmlspecialchars(substr($ua, 0, 20)) . '...';
                                        }
                                    ?>
                                </td>
                                <td><?= date('d/m/Y H:i', strtotime($sesion['inicio'])) ?></td>
                                <td><?= date('d/m/Y H:i', strtotime($sesion['ultimaActividad'])) ?></td>
                                <td>
                                    <?php if ($sesion['session_id'] !== session_id()): ?>
                                        <form method="POST" style="display: inline;">
                                            <input type="hidden" name="sesion_id" value="<?= intval($sesion['id']) ?>">
                                            <button type="submit" name="cerrar_sesion" class="btn btn-danger" style="font-size: 0.875rem; padding: 0.4rem 0.8rem;" onclick="return confirm('¿Cerrar esta sesión?')">Cerrar</button>
                                        </form>
                                    <?php else: ?>
                                        <span style="color: #6b7280;">-</span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>

    <div class="tarjeta mt-3">
        <div class="tarjeta-titulo">📋 Auditoría de Logins</div>
        <div class="tarjeta-subtitulo">Historial de tus últimos intentos de inicio de sesión</div>

        <?php if (empty($auditoria)): ?>
            <p style="text-align: center; padding: 2rem;">No hay registros de auditoría</p>
        <?php else: ?>
            <div style="overflow-x: auto;">
                <table class="tabla">
                    <thead>
                        <tr>
                            <th>Fecha</th>
                            <th>Email</th>
                            <th>IP Address</th>
                            <th>Estado</th>
                            <th>Razón</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($auditoria as $registro): ?>
                            <tr style="background-color: <?= $registro['exitoso'] ? '#dcfce7' : '#fee2e2' ?>;">
                                <td><?= date('d/m/Y H:i:s', strtotime($registro['fecha'])) ?></td>
                                <td><?= htmlspecialchars($registro['email']) ?></td>
                                <td><?= htmlspecialchars($registro['ip_address']) ?></td>
                                <td>
                                    <?php if ($registro['exitoso']): ?>
                                        <span class="badge badge-activa">✓ Exitoso</span>
                                    <?php else: ?>
                                        <span class="badge" style="background: #fee2e2; color: #991b1b;">✗ Fallido</span>
                                    <?php endif; ?>
                                </td>
                                <td><?= htmlspecialchars($registro['razon']) ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>

    <div class="tarjeta mt-3">
        <div class="tarjeta-titulo">🔐 Información de Seguridad</div>
        <ul style="list-style: none; padding: 0;">
            <li style="padding: 0.75rem 0; border-bottom: 1px solid #e5e7eb;">
                <strong>Sesiones activas:</strong> <?= count($sesiones) ?>
            </li>
            <li style="padding: 0.75rem 0; border-bottom: 1px solid #e5e7eb;">
                <strong>Última actividad:</strong> <?= date('d/m/Y H:i:s') ?>
            </li>
            <li style="padding: 0.75rem 0;">
                <strong>Sesión actual:</strong> <?= substr(session_id(), 0, 20) ?>...
            </li>
        </ul>
    </div>

    <div style="margin-top: 2rem;">
        <a href="<?= APP_URL ?>/public/perfil.php" class="btn btn-secondary">← Volver a Perfil</a>
    </div>
</div>

<?php include __DIR__ . '/../templates/footer.php'; ?>
