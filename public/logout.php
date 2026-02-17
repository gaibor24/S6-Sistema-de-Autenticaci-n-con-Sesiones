<?php
/**
 * Página de Logout
 */

require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../classes/Autenticacion.php';

// Cerrar sesión
Autenticacion::logout();

// Redirigir a página de login con mensaje
header('Location: ' . APP_URL . '/public/login.php?logout=1');
exit;
?>
