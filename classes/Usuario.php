<?php
/**
 * Clase Usuario
 * Maneja operaciones CRUD y lógica de usuario
 */

class Usuario {
    private int $id;
    private string $nombre;
    private string $email;
    private string $contraseña;
    private \DateTime $fechaRegistro;
    private bool $activo;

    public function __construct(int $id = 0, string $nombre = '', string $email = '', bool $activo = true) {
        $this->id = $id;
        $this->nombre = $nombre;
        $this->email = $email;
        $this->activo = $activo;
        $this->fechaRegistro = new \DateTime();
    }

    // Getters
    public function getId(): int { return $this->id; }
    public function getNombre(): string { return $this->nombre; }
    public function getEmail(): string { return $this->email; }
    public function estaActivo(): bool { return $this->activo; }
    public function getFechaRegistro(): \DateTime { return $this->fechaRegistro; }

    // Setters
    public function setNombre(string $nombre): void { $this->nombre = trim($nombre); }
    public function setEmail(string $email): void { $this->email = trim(strtolower($email)); }
    public function setContraseña(string $contraseña): void { 
        $this->contraseña = password_hash($contraseña, PASSWORD_ALGORITHM, PASSWORD_OPTIONS);
    }
    public function setActivo(bool $activo): void { $this->activo = $activo; }

    /**
     * Verificar contraseña
     */
    public function verificarContraseña(string $contraseña): bool {
        return password_verify($contraseña, $this->contraseña);
    }

    /**
     * Registrar nuevo usuario
     */
    public static function registrar(string $nombre, string $email, string $contraseña): bool {
        try {
            $db = Database::obtener();
            
            // Validaciones
            if (!self::validarEmail($email)) {
                throw new Exception('Email inválido');
            }
            
            if (!self::validarContraseña($contraseña)) {
                throw new Exception('La contraseña debe tener al menos 8 caracteres');
            }

            if (self::emailExiste($email)) {
                throw new Exception('El email ya está registrado');
            }

            $contraseñaHash = password_hash($contraseña, PASSWORD_ALGORITHM, PASSWORD_OPTIONS);

            $db->ejecutar(
                "INSERT INTO usuarios (nombre, email, contraseña) VALUES (:nombre, :email, :contraseña)",
                [
                    ':nombre' => trim($nombre),
                    ':email' => trim(strtolower($email)),
                    ':contraseña' => $contraseñaHash
                ]
            );

            return true;
        } catch (Exception $e) {
            $_SESSION['error'] = $e->getMessage();
            return false;
        }
    }

    /**
     * Obtener usuario por email
     */
    public static function obtenerPorEmail(string $email): ?self {
        $db = Database::obtener();
        $resultado = $db->obtenerUno(
            "SELECT id, nombre, email, activo, fecha_registro FROM usuarios WHERE email = :email AND activo = 1",
            [':email' => strtolower($email)]
        );

        if (!$resultado) {
            return null;
        }

        $usuario = new self(
            $resultado['id'],
            $resultado['nombre'],
            $resultado['email'],
            (bool)$resultado['activo']
        );

        return $usuario;
    }

    /**
     * Obtener usuario por ID
     */
    public static function obtenerPorId(int $id): ?self {
        $db = Database::obtener();
        $resultado = $db->obtenerUno(
            "SELECT id, nombre, email, activo, fecha_registro FROM usuarios WHERE id = :id AND activo = 1",
            [':id' => $id]
        );

        if (!$resultado) {
            return null;
        }

        $usuario = new self(
            $resultado['id'],
            $resultado['nombre'],
            $resultado['email'],
            (bool)$resultado['activo']
        );

        return $usuario;
    }

    /**
     * Validar email
     */
    public static function validarEmail(string $email): bool {
        return filter_var($email, FILTER_VALIDATE_EMAIL) !== false;
    }

    /**
     * Validar contraseña
     */
    public static function validarContraseña(string $contraseña): bool {
        return strlen($contraseña) >= 8;
    }

    /**
     * Verificar si email existe
     */
    public static function emailExiste(string $email): bool {
        $db = Database::obtener();
        $resultado = $db->obtenerUno(
            "SELECT id FROM usuarios WHERE email = :email",
            [':email' => strtolower($email)]
        );
        return $resultado !== null;
    }

    /**
     * Actualizar perfil de usuario
     */
    public function actualizar(): bool {
        try {
            $db = Database::obtener();
            $db->ejecutar(
                "UPDATE usuarios SET nombre = :nombre WHERE id = :id",
                [
                    ':nombre' => $this->nombre,
                    ':id' => $this->id
                ]
            );
            return true;
        } catch (Exception $e) {
            return false;
        }
    }

    /**
     * Cambiar contraseña
     */
    public function cambiarContraseña(string $contraseñaAnterior, string $contraseñaNueva): bool {
        try {
            $db = Database::obtener();
            
            // Obtener contraseña actual de BD
            $resultado = $db->obtenerUno(
                "SELECT contraseña FROM usuarios WHERE id = :id",
                [':id' => $this->id]
            );

            if (!$resultado || !password_verify($contraseñaAnterior, $resultado['contraseña'])) {
                throw new Exception('Contraseña anterior incorrecta');
            }

            if (!self::validarContraseña($contraseñaNueva)) {
                throw new Exception('La contraseña debe tener al menos 8 caracteres');
            }

            $contraseñaHash = password_hash($contraseñaNueva, PASSWORD_ALGORITHM, PASSWORD_OPTIONS);
            
            $db->ejecutar(
                "UPDATE usuarios SET contraseña = :contraseña WHERE id = :id",
                [
                    ':contraseña' => $contraseñaHash,
                    ':id' => $this->id
                ]
            );

            return true;
        } catch (Exception $e) {
            $_SESSION['error'] = $e->getMessage();
            return false;
        }
    }
}
?>
