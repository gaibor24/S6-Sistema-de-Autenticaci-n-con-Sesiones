<?php
/**
 * Configuración Avanzada de Seguridad
 * Incluye configuraciones adicionales para mayor seguridad
 */

// Seguridad adicional con headers
function configurarHeadersSeguridad() {
    // Prevenir ataques XSS
    header('X-XSS-Protection: 1; mode=block');
    
    // Prevenir MIME sniffing
    header('X-Content-Type-Options: nosniff');
    
    // Prevenir Clickjacking
    header('X-Frame-Options: SAMEORIGIN');
    
    // Política de referencias
    header('Referrer-Policy: strict-origin-when-cross-origin');
    
    // Content Security Policy (básico)
    header("Content-Security-Policy: default-src 'self'; script-src 'self' 'unsafe-inline'; style-src 'self' 'unsafe-inline'");
    
    // HTTPS hsts (solo en producción con HTTPS)
    if (COOKIE_SECURE) {
        header('Strict-Transport-Security: max-age=31536000; includeSubDomains');
    }
}

/**
 * Validar CSRF Token (si necesitas implementarlo)
 */
class CSRFProtection {
    /**
     * Generar token CSRF
     */
    public static function generarToken() {
        if (empty($_SESSION['csrf_token'])) {
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        }
        return $_SESSION['csrf_token'];
    }

    /**
     * Validar token CSRF
     */
    public static function validarToken($token) {
        return isset($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], $token);
    }

    /**
     * Obtener campo input para formulario
     */
    public static function obtenerInput() {
        $token = self::generarToken();
        return "<input type='hidden' name='csrf_token' value='" . htmlspecialchars($token) . "'>";
    }
}

/**
 * Rate Limiting para prevenir fuerza bruta
 */
class RateLimiter {
    private static string $keyPrefijoIp = 'rate_limit_';
    private static int $intentosSinLimite = 5;
    private static int $ventanaSegundos = 900; // 15 minutos

    /**
     * Verificar si IP está bloqueada
     */
    public static function estasBloqueado(string $ip): bool {
        $clave = self::$keyPrefijoIp . hash('sha256', $ip);
        
        // Simple implementación usando archivo
        $archivo = __DIR__ . '/../logs/' . $clave . '.txt';
        
        if (file_exists($archivo)) {
            $datos = file_get_contents($archivo);
            $partes = explode('|', $datos);
            
            if (count($partes) === 2) {
                $intentos = (int)$partes[0];
                $timestamp = (int)$partes[1];
                
                // Si pasó la ventana de tiempo, limpiar
                if ((time() - $timestamp) > self::$ventanaSegundos) {
                    unlink($archivo);
                    return false;
                }
                
                return $intentos >= self::$intentosSinLimite;
            }
        }
        
        return false;
    }

    /**
     * Registrar intento fallido
     */
    public static function registrarIntentoFallido(string $ip): void {
        $clave = self::$keyPrefijoIp . hash('sha256', $ip);
        $archivo = __DIR__ . '/../logs/' . $clave . '.txt';
        
        $intentos = 1;
        $timestamp = time();
        
        if (file_exists($archivo)) {
            $datos = file_get_contents($archivo);
            $partes = explode('|', $datos);
            
            if (count($partes) === 2) {
                $intentos = (int)$partes[0] + 1;
                $timestamp = (int)$partes[1]; // Mantener timestamp original
            }
        }
        
        file_put_contents($archivo, $intentos . '|' . $timestamp);
    }

    /**
     * Limpiar intentos fallidos
     */
    public static function limpiarIntentos(string $ip): void {
        $clave = self::$keyPrefijoIp . hash('sha256', $ip);
        $archivo = __DIR__ . '/../logs/' . $clave . '.txt';
        
        if (file_exists($archivo)) {
            unlink($archivo);
        }
    }
}

/**
 * Validaciones adicionales
 */
class Validador {
    /**
     * Sanitizar entrada de usuario
     */
    public static function sanitizar(string $entrada): string {
        return trim(htmlspecialchars($entrada, ENT_QUOTES, 'UTF-8'));
    }

    /**
     * Validar URL
     */
    public static function validarUrl(string $url): bool {
        return filter_var($url, FILTER_VALIDATE_URL) !== false;
    }

    /**
     * Validar IP
     */
    public static function validarIP(string $ip): bool {
        return filter_var($ip, FILTER_VALIDATE_IP) !== false;
    }

    /**
     * Validar teléfono (formato internacional)
     */
    public static function validarTelefono(string $telefono): bool {
        return preg_match('/^\+?[1-9]\d{1,14}$/', $telefono) === 1;
    }

    /**
     * Validar nombre de usuario
     */
    public static function validarNombreUsuario(string $nombre): bool {
        // Almacenar 3-20 caracteres, alfanuméricos y guines
        return preg_match('/^[a-zA-Z0-9_-]{3,20}$/', $nombre) === 1;
    }
}

/**
 * Logging seguro
 */
class Logger {
    private static string $dirLogs = __DIR__ . '/../logs';

    /**
     * Registrar evento
     */
    public static function registrar(string $nivel, string $mensaje, array $contexto = []): void {
        if (!is_dir(self::$dirLogs)) {
            mkdir(self::$dirLogs, 0755, true);
        }

        $timestamp = date('Y-m-d H:i:s');
        $contextoJson = !empty($contexto) ? ' | ' . json_encode($contexto) : '';
        $linea = "[$timestamp] [$nivel] $mensaje$contextoJson\n";
        
        $archivo = self::$dirLogs . '/' . date('Y-m-d') . '.log';
        file_put_contents($archivo, $linea, FILE_APPEND);
    }

    /**
     * Log de información
     */
    public static function info(string $mensaje, array $contexto = []): void {
        self::registrar('INFO', $mensaje, $contexto);
    }

    /**
     * Log de advertencia
     */
    public static function warning(string $mensaje, array $contexto = []): void {
        self::registrar('WARNING', $mensaje, $contexto);
    }

    /**
     * Log de error
     */
    public static function error(string $mensaje, array $contexto = []): void {
        self::registrar('ERROR', $mensaje, $contexto);
    }

    /**
     * Log de seguridad
     */
    public static function security(string $mensaje, array $contexto = []): void {
        self::registrar('SECURITY', $mensaje, $contexto);
    }
}

// Configurar headers de seguridad automáticamente
configurarHeadersSeguridad();
?>
