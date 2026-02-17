<?php
/**
 * Clase Autenticación
 * Maneja login, logout y autenticación del usuario
 */

class Autenticacion {
    
    /**
     * Inicializar sesión segura
     */
    public static function inicializarSesion(): void {
        if (session_status() !== PHP_SESSION_ACTIVE) {
            ini_set('session.name', SESSION_NAME);
            ini_set('session.use_strict_mode', 1);
            ini_set('session.use_only_cookies', 1);
            ini_set('session.cookie_lifetime', SESSION_LIFETIME);
            ini_set('session.cookie_httponly', COOKIE_HTTPONLY ? 1 : 0);
            ini_set('session.cookie_secure', COOKIE_SECURE ? 1 : 0);
            ini_set('session.cookie_samesite', COOKIE_SAMESITE);
            ini_set('session.gc_maxlifetime', SESSION_LIFETIME);
            
            session_start();
            
            // Regenerar ID de sesión
            if (!isset($_SESSION['_creado']) || (time() - $_SESSION['_creado']) > 300) {
                session_regenerate_id(true);
                $_SESSION['_creado'] = time();
            }
        }
    }

    /**
     * Login de usuario
     */
    public static function login(string $email, string $contraseña, bool $recordarme = false): bool {
        self::inicializarSesion();
        
        $ip = self::obtenerIP();
        $userAgent = $_SERVER['HTTP_USER_AGENT'] ?? '';
        
        try {
            // Obtener usuario
            $usuario = Usuario::obtenerPorEmail($email);
            
            if (!$usuario) {
                self::registrarAuditoria(null, $email, $ip, $userAgent, false, 'Usuario no encontrado');
                throw new Exception('Email o contraseña incorrectos');
            }

            // Obtener contraseña de BD para verificar
            $db = Database::obtener();
            $resultado = $db->obtenerUno(
                "SELECT contraseña FROM usuarios WHERE id = :id",
                [':id' => $usuario->getId()]
            );

            if (!$resultado || !password_verify($contraseña, $resultado['contraseña'])) {
                self::registrarAuditoria($usuario->getId(), $email, $ip, $userAgent, false, 'Contraseña incorrecta');
                throw new Exception('Email o contraseña incorrectos');
            }

            // Crear sesión
            $_SESSION['usuario_id'] = $usuario->getId();
            $_SESSION['email'] = $usuario->getEmail();
            $_SESSION['nombre'] = $usuario->getNombre();
            $_SESSION['_autenticado'] = true;
            $_SESSION['_ip'] = $ip;
            $_SESSION['_user_agent'] = $userAgent;
            $_SESSION['_inicio_sesion'] = time();

            // Registrar en BD
            $sessionId = session_id();
            $db->ejecutar(
                "INSERT INTO sesiones (usuario_id, session_id, ip_address, user_agent) VALUES (:usuario_id, :session_id, :ip, :user_agent)",
                [
                    ':usuario_id' => $usuario->getId(),
                    ':session_id' => $sessionId,
                    ':ip' => $ip,
                    ':user_agent' => $userAgent
                ]
            );

            self::registrarAuditoria($usuario->getId(), $email, $ip, $userAgent, true, 'Login exitoso');

            // Recordarme
            if ($recordarme) {
                self::crearTokenRecuerdo($usuario->getId());
            }

            return true;

        } catch (Exception $e) {
            $_SESSION['error'] = $e->getMessage();
            return false;
        }
    }

    /**
     * Verificar si usuario está autenticado
     */
    public static function estaAutenticado(): bool {
        self::inicializarSesion();
        
        if (empty($_SESSION['_autenticado']) || empty($_SESSION['usuario_id'])) {
            return false;
        }

        // Validar sesión en BD
        $db = Database::obtener();
        $resultado = $db->obtenerUno(
            "SELECT id FROM sesiones WHERE usuario_id = :usuario_id AND session_id = :session_id AND activa = 1",
            [
                ':usuario_id' => $_SESSION['usuario_id'],
                ':session_id' => session_id()
            ]
        );

        if (!$resultado) {
            session_destroy();
            return false;
        }

        // Validar IP y User-Agent (opcional pero recomendado)
        $ip = self::obtenerIP();
        $userAgent = $_SERVER['HTTP_USER_AGENT'] ?? '';

        if ($_SESSION['_ip'] !== $ip || $_SESSION['_user_agent'] !== $userAgent) {
            // Podría ser sospechoso, pero es opcional bloquear
            // Por ahora solo registramos
        }

        // Actualizar última actividad
        $db->ejecutar(
            "UPDATE sesiones SET ultimaActividad = NOW() WHERE session_id = :session_id",
            [':session_id' => session_id()]
        );

        return true;
    }

    /**
     * Logout del usuario
     */
    public static function logout(): void {
        self::inicializarSesion();

        if (isset($_SESSION['usuario_id'])) {
            $db = Database::obtener();
            
            // Marcar sesión como inactiva
            $db->ejecutar(
                "UPDATE sesiones SET activa = 0 WHERE session_id = :session_id",
                [':session_id' => session_id()]
            );
        }

        // Eliminar cookies
        self::eliminarCookies();

        // Destruir sesión
        $_SESSION = [];
        session_destroy();
    }

    /**
     * Crear token de recordarme
     */
    private static function crearTokenRecuerdo(int $usuarioId): void {
        try {
            $selector = bin2hex(random_bytes(9));
            $token = bin2hex(random_bytes(32));
            $tokenHash = hash('sha256', $token . COOKIE_SECURE);
            $expiration = date('Y-m-d H:i:s', time() + REMEMBER_LIFETIME);

            $db = Database::obtener();
            $db->ejecutar(
                "DELETE FROM remember_tokens WHERE usuario_id = :usuario_id",
                [':usuario_id' => $usuarioId]
            );

            $db->ejecutar(
                "INSERT INTO remember_tokens (usuario_id, selector, token, fecha_expiracion) 
                 VALUES (:usuario_id, :selector, :token, :expiration)",
                [
                    ':usuario_id' => $usuarioId,
                    ':selector' => $selector,
                    ':token' => $tokenHash,
                    ':expiration' => $expiration
                ]
            );

            $cookieValue = $selector . ':' . $token;
            setcookie(
                'remember_me',
                $cookieValue,
                [
                    'expires' => time() + REMEMBER_LIFETIME,
                    'path' => '/',
                    'domain' => $_SERVER['HTTP_HOST'] ?? '',
                    'secure' => COOKIE_SECURE,
                    'httponly' => COOKIE_HTTPONLY,
                    'samesite' => COOKIE_SAMESITE
                ]
            );
        } catch (Exception $e) {
            error_log('Error al crear token de recordarme: ' . $e->getMessage());
        }
    }

    /**
     * Validar y recuperar sesión por cookie de recordarme
     */
    public static function validarCookieRecuerdo(): bool {
        if (!isset($_COOKIE['remember_me'])) {
            return false;
        }

        try {
            list($selector, $token) = explode(':', $_COOKIE['remember_me'], 2);
            
            if (!$selector || !$token) {
                return false;
            }

            $db = Database::obtener();
            $resultado = $db->obtenerUno(
                "SELECT usuario_id, token FROM remember_tokens 
                 WHERE selector = :selector AND fecha_expiracion > NOW()",
                [':selector' => $selector]
            );

            if (!$resultado) {
                self::eliminarCookieRecuerdo();
                return false;
            }

            $tokenHash = hash('sha256', $token . COOKIE_SECURE);
            
            if (!hash_equals($resultado['token'], $tokenHash)) {
                // Posible ataque - eliminar token
                $db->ejecutar(
                    "DELETE FROM remember_tokens WHERE selector = :selector",
                    [':selector' => $selector]
                );
                self::eliminarCookieRecuerdo();
                return false;
            }

            // Token válido - restaurar sesión
            $usuario = Usuario::obtenerPorId($resultado['usuario_id']);
            if (!$usuario) {
                return false;
            }

            self::inicializarSesion();
            $_SESSION['usuario_id'] = $usuario->getId();
            $_SESSION['email'] = $usuario->getEmail();
            $_SESSION['nombre'] = $usuario->getNombre();
            $_SESSION['_autenticado'] = true;
            $_SESSION['_recuperado_por_cookie'] = true;

            // Crear nuevo token de recordarme
            self::crearTokenRecuerdo($usuario->getId());

            return true;

        } catch (Exception $e) {
            error_log('Error validando cookie de recordarme: ' . $e->getMessage());
            return false;
        }
    }

    /**
     * Obtener IP del cliente
     */
    private static function obtenerIP(): string {
        if (!empty($_SERVER['HTTP_CF_CONNECTING_IP'])) {
            return $_SERVER['HTTP_CF_CONNECTING_IP'];
        } elseif (!empty($_SERVER['HTTP_X_FORWARDED_FOR'])) {
            return explode(',', $_SERVER['HTTP_X_FORWARDED_FOR'])[0];
        } else {
            return $_SERVER['REMOTE_ADDR'] ?? 'desconocida';
        }
    }

    /**
     * Registrar intento de login en auditoría
     */
    private static function registrarAuditoria(?int $usuarioId, string $email, string $ip, string $userAgent, bool $exitoso, string $razon): void {
        try {
            $db = Database::obtener();
            $db->ejecutar(
                "INSERT INTO auditoria_login (usuario_id, email, ip_address, user_agent, exitoso, razon) 
                 VALUES (:usuario_id, :email, :ip, :user_agent, :exitoso, :razon)",
                [
                    ':usuario_id' => $usuarioId,
                    ':email' => $email,
                    ':ip' => $ip,
                    ':user_agent' => substr($userAgent, 0, 255),
                    ':exitoso' => $exitoso ? 1 : 0,
                    ':razon' => $razon
                ]
            );
        } catch (Exception $e) {
            error_log('Error registrando auditoría: ' . $e->getMessage());
        }
    }

    /**
     * Eliminar cookies de sesión
     */
    private static function eliminarCookies(): void {
        setcookie(SESSION_NAME, '', time() - 3600, '/', '', COOKIE_SECURE, COOKIE_HTTPONLY);
        self::eliminarCookieRecuerdo();
    }

    /**
     * Eliminar cookie de recordarme
     */
    private static function eliminarCookieRecuerdo(): void {
        setcookie('remember_me', '', time() - 3600, '/', '', COOKIE_SECURE, COOKIE_HTTPONLY);
    }

    /**
     * Obtener sesiones activas del usuario
     */
    public static function obtenerSesionesActivas(int $usuarioId): array {
        $db = Database::obtener();
        return $db->obtenerTodos(
            "SELECT id, session_id, ip_address, user_agent, inicio, ultimaActividad 
             FROM sesiones WHERE usuario_id = :usuario_id AND activa = 1",
            [':usuario_id' => $usuarioId]
        );
    }

    /**
     * Cerrar sesión específica (forzado)
     */
    public static function cerrarSesion(int $sesionId): bool {
        try {
            $db = Database::obtener();
            $db->ejecutar(
                "UPDATE sesiones SET activa = 0 WHERE id = :id",
                [':id' => $sesionId]
            );
            return true;
        } catch (Exception $e) {
            return false;
        }
    }
}
?>
