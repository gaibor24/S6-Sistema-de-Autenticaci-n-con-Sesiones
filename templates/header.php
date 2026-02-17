<?php
/**
 * Header - Incluido en todas las páginas
 */
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title><?= isset($titulo) ? htmlspecialchars($titulo) . ' - ' : '' ?><?= APP_NAME ?></title>
    <link rel="stylesheet" href="<?= APP_URL ?>/css/style.css">
</head>
<body>
    <div class="contenedor-principal">
        <!-- Mensajes de notificación -->
        <?php if (isset($_GET['logout']) && $_GET['logout'] == 1): ?>
            <div style="background: #dcfce7; border-left: 4px solid #10b981; padding: 1rem; margin: 1rem 0; text-align: center; color: #166534;">
                <strong>✓ Sesión cerrada correctamente</strong>
                Tu sesión ha sido terminada de forma segura.
            </div>
        <?php endif; ?>

        <!-- Navbar -->
        <nav class="navbar">
            <div class="navbar-contenedor">
                <div class="navbar-logo">
                    <a href="<?= APP_URL ?>">🔐 <?= APP_NAME ?></a>
                </div>
                <ul class="navbar-menu">
                    <li><a href="<?= APP_URL ?>">Inicio</a></li>
                    <?php if (\Autenticacion::estaAutenticado()): ?>
                        <li><a href="<?= APP_URL ?>/public/perfil.php">👤 <?= htmlspecialchars($_SESSION['nombre']) ?></a></li>
                        <li><a href="<?= APP_URL ?>/admin/sesiones.php">⚙️ Sesiones</a></li>
                        <li><a href="<?= APP_URL ?>/public/logout.php" class="btn-logout">Cerrar Sesión</a></li>
                    <?php else: ?>
                        <li><a href="<?= APP_URL ?>/public/login.php">Iniciar Sesión</a></li>
                        <li><a href="<?= APP_URL ?>/public/registro.php" class="btn-registro">Registrarse</a></li>
                    <?php endif; ?>
                </ul>
            </div>
        </nav>

        <!-- Contenido principal -->
        <main class="main-content">
