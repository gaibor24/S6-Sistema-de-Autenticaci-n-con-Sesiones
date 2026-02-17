# 🔐 Sistema de Autenticación Completo en PHP 8

Sistema de autenticación seguro implementado en PHP 8 con manejo profesional de sesiones, cookies seguras, validación de usuarios y auditoría completa.

## ✨ Características Implementadas

### Autenticación y Registro
- ✅ Formulario de registro con validación completa
- ✅ Validación de email único
- ✅ Contraseñas encriptadas con bcrypt (costo 12)
- ✅ Validación de fortaleza de contraseña (mínimo 8 caracteres)
- ✅ Formulario de login seguro

### Seguridad de Sesiones
- ✅ Sesiones PHP seguras con regeneración automática de ID
- ✅ Validación de IP y User-Agent
- ✅ Timeout de sesión configurable
- ✅ Almacenamiento de sesiones en base de datos
- ✅ Cierre seguro de sesiones

### Cookies Seguras
- ✅ Funcionalidad "Recordarme" con cookies seguras
- ✅ Cookies HttpOnly (no accesibles desde JavaScript)
- ✅ Cookies con atributo Secure (solo HTTPS en producción)
- ✅ Tokens de recordarme hasheados
- ✅ Validación de tokens con token binding

### Gestión de Sesiones
- ✅ Panel de sesiones activas
- ✅ Visualización de dispositivos conectados
- ✅ Cierre forzado de sesiones remotas
- ✅ Información de IP y navegador por sesión

### Auditoría y Seguridad
- ✅ Registro de todos los intentos de login
- ✅ Captura de IP, navegador y resultado
- ✅ Historial de intentos fallidos
- ✅ Identificación de cambios de IP sospechosos
- ✅ Headers de seguridad (X-Content-Type-Options, X-Frame-Options, etc.)

### Perfil de Usuario
- ✅ Página de perfil protegida (solo autenticados)
- ✅ Visualización de información personal
- ✅ Cambio de contraseña con verificación actual
- ✅ Información de sesión actual

## 📋 Estructura del Proyecto

```
inicio/
├── config/
│   ├── config.php           # Configuración global
│   └── database.php         # Conexión y gestión de BD
├── classes/
│   ├── Usuario.php          # Clase de usuario
│   └── Autenticacion.php    # Clase de autenticación
├── public/
│   ├── index.php            # Página de inicio
│   ├── registro.php         # Formulario de registro
│   ├── login.php            # Formulario de login
│   ├── logout.php           # Cierre de sesión
│   └── perfil.php           # Perfil de usuario
├── admin/
│   └── sesiones.php         # Panel de sesiones activas
├── templates/
│   ├── header.php           # Encabezado compartido
│   └── footer.php           # Pie de página compartido
├── css/
│   └── style.css            # Estilos principales
├── js/
│   └── main.js              # Scripts JavaScript
├── install.php              # Página de instalación
└── README.md                # Este archivo
```

## 🚀 Instalación y Configuración

### 1. Requisitos Previos

- PHP 8.0 o superior
- MySQL 5.7 o superior
- XAMPP u otro servidor web local
- Extensión PDO MySQL habilitada

### 2. Configuración de la Base de Datos

#### Opción A: Usando phpMyAdmin

1. Abre phpMyAdmin (http://localhost/phpmyadmin)
2. Crea una nueva base de datos llamada `autenticacion`
3. Selecciona UTF-8 como charset

#### Opción B: Usando línea de comandos

```bash
mysql -u root -p
```

```sql
CREATE DATABASE autenticacion CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE autenticacion;
```

### 3. Configuración de la Aplicación

1. Abre `config/config.php`
2. Ajusta las variables según tu entorno:

```php
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');  // Tu contraseña de MySQL
define('DB_NAME', 'autenticacion');
```

### 4. Inicializar la Base de Datos

1. En tu navegador, accede a:
   ```
   http://localhost/S6 Sistema de Autenticación con Sesiones, Cookies y Testing/inicio/install.php
   ```

2. Haz clic en "Inicializar Base de Datos"

3. Las tablas se crearán automáticamente:
   - `usuarios` - Tabla de usuarios
   - `sesiones` - Registro de sesiones activas
   - `remember_tokens` - Tokens de "Recordarme"
   - `auditoria_login` - Hit de intentos de login

### 5. ¡Listo!

Accede a la aplicación:
```
http://localhost/S6 Sistema de Autenticación con Sesiones, Cookies y Testing/inicio/public/index.php
```

## 👤 Credenciales de Demo

Después de inicializar la BD, puedes usar:

**Email:** demo@example.com  
**Contraseña:** DemoPassword123

## 📖 Guía de Uso

### Registro

1. Accede a `/public/registro.php`
2. Completa el formulario con:
   - Nombre completo
   - Email único
   - Contraseña (mínimo 8 caracteres)
3. Haz clic en "Registrarse"
4. Tu cuenta estará lista para usar

### Login

1. Accede a `/public/login.php`
2. Introduzca su email y contraseña
3. **Opción "Recordarme"**: Crea una cookie válida por 30 días
   - La cookie es segura y no accesible desde JavaScript
   - Se valida cada vez que visitas el sitio
   - Se usa token binding para máxima seguridad
4. Haz clic en "Iniciar Sesión"

### Perfil de Usuario

1. Una vez autenticado, accede a `/public/perfil.php`
2. Visualiza tu información:
   - Email
   - Nombre
   - Fecha de registro
   - ID de sesión
   - IP actual
3. Opción para cambiar contraseña

### Gestión de Sesiones

1. Accede a `/admin/sesiones.php`
2. Visualiza todas tus sesiones activas:
   - IP de cada dispositivo
   - Navegador utilizado
   - Hora de inicio
   - Última actividad
3. Cierra sesiones remotas haciendo clic en "Cerrar"
4. Consulta el historial de login con auditoría completa

### Logout

1. Haz clic en "Cerrar Sesión" en la navegación
2. Tu sesión se elimina completamente
3. Las cookies se limpian automáticamente
4. Los datos se sincronizan con la BD

## 🔐 Mecanismos de Seguridad

### Contraseñas

- **Algoritmo**: Bcrypt con costo 12
- **Validación**: Mínimo 8 caracteres
- **Storage**: Hash irreversible en BD
- **Verificación**: password_verify() para comparación segura

### Sesiones

```php
// Propiedades seguras de sesión
session.use_strict_mode = 1              // Solo IDs de sesión válidos
session.use_only_cookies = 1             // No usar URL rewriting
session.cookie_httponly = true           // No accesible desde JS
session.cookie_secure = false            // true en HTTPS
session.cookie_samesite = 'Lax'         // CSRF protection
session.gc_maxlifetime = 3600            // 1 hora de timeout
```

### Cookies de Recordarme

- **Tipo**: HttpOnly y Secure
- **Validez**: 30 días
- **Almacenamiento**: Hash SHA256 de token
- **Validación**: Comparación constante (hash_equals)
- **Protección**: Token binding (selector + token)

### Validación de Sesión

```php
// Se valida en cada petición:
✓ ID de sesión válido
✓ Usuario autenticado
✓ IP de origen
✓ User-Agent
✓ Sesión activa en BD
```

### Auditoría

Se registra cada intento de login:
- Email del usuario
- IP address
- User-Agent completo
- Resultado (exitoso/fallido)
- Razón del fallo
- Timestamp exacto

### Headers de Seguridad

```
X-Content-Type-Options: nosniff
X-Frame-Options: SAMEORIGIN
X-XSS-Protection: 1; mode=block
Referrer-Policy: strict-origin-when-cross-origin
```

## 🗄️ Esquema de Base de Datos

### Tabla: usuarios

| Campo | Tipo | Descripción |
|-------|------|-------------|
| id | INT | PK Auto-increment |
| nombre | VARCHAR(100) | Nombre del usuario |
| email | VARCHAR(100) | Email único |
| contraseña | VARCHAR(255) | Hash bcrypt |
| fecha_registro | TIMESTAMP | Registro automático |
| fecha_actualizacion | TIMESTAMP | Auto-actualización |
| activo | BOOLEAN | Estado del usuario |

### Tabla: sesiones

| Campo | Tipo | Descripción |
|-------|------|-------------|
| id | INT | PK Auto-increment |
| usuario_id | INT | FK a usuarios |
| session_id | VARCHAR(128) | ID único de sesión |
| ip_address | VARCHAR(45) | IP del cliente |
| user_agent | VARCHAR(255) | Navegador |
| inicio | TIMESTAMP | Hora de inicio |
| ultimaActividad | TIMESTAMP | Última actividad |
| activa | BOOLEAN | Estado de sesión |

### Tabla: remember_tokens

| Campo | Tipo | Descripción |
|-------|------|-------------|
| id | INT | PK Auto-increment |
| usuario_id | INT | FK a usuarios |
| selector | VARCHAR(255) | Selector para búsqueda |
| token | VARCHAR(255) | Hash del token |
| fecha_expiracion | DATETIME | Expiración de cookie |
| creado | TIMESTAMP | Timestamp de creación |

### Tabla: auditoria_login

| Campo | Tipo | Descripción |
|-------|------|-------------|
| id | INT | PK Auto-increment |
| usuario_id | INT | FK a usuarios (nullable) |
| email | VARCHAR(100) | Email intentado |
| ip_address | VARCHAR(45) | IP de origen |
| user_agent | VARCHAR(255) | Navegador |
| exitoso | BOOLEAN | Resultado del intento |
| razon | VARCHAR(255) | Razón si falló |
| fecha | TIMESTAMP | Momento del intento |

## 💻 Ejemplos de Código

### Usar la Autenticación en una Página Protegida

```php
<?php
require_once 'config/config.php';
require_once 'config/database.php';
require_once 'classes/Usuario.php';
require_once 'classes/Autenticacion.php';

// Inicializar sesión
Autenticacion::inicializarSesion();

// Verificar autenticación
if (!Autenticacion::estaAutenticado()) {
    header('Location: /login.php');
    exit;
}

// Usuario autenticado
$usuarioId = $_SESSION['usuario_id'];
$usuario = Usuario::obtenerPorId($usuarioId);

echo "Bienvenido, " . htmlspecialchars($usuario->getNombre());
?>
```

### Registrar un Nuevo Usuario

```php
<?php
if (Usuario::registrar('Juan Pérez', 'juan@example.com', 'MiContraseña123')) {
    echo "Usuario registrado exitosamente";
} else {
    echo "Error: " . $_SESSION['error'];
}
?>
```

### Obtener Sesiones Activas

```php
<?php
$sesiones = Autenticacion::obtenerSesionesActivas($_SESSION['usuario_id']);

foreach ($sesiones as $sesion) {
    echo "IP: " . $sesion['ip_address'] . "\n";
    echo "Navegador: " . $sesion['user_agent'] . "\n";
    echo "Última actividad: " . $sesion['ultimaActividad'] . "\n";
}
?>
```

## 🧪 Testing

### Casos de Prueba Recomendados

1. **Registro**
   - ✓ Email válido e inválido
   - ✓ Contraseñas que no coinciden
   - ✓ Email duplicado
   - ✓ Contraseña muy corta

2. **Login**
   - ✓ Credenciales correctas
   - ✓ Email incorrecto
   - ✓ Contraseña incorrecta
   - ✓ Con "Recordarme" activado

3. **Sesiones**
   - ✓ Validar IP en sesión
   - ✓ Cambiar User-Agent
   - ✓ Cerrar sesión remota
   - ✓ Timeout de sesión

4. **Cookies**
   - ✓ Cookie de recordarme persiste
   - ✓ Cookie se valida en nuevo login
   - ✓ Cookie expira después de 30 días
   - ✓ Cookie se elimina en logout

5. **Auditoría**
   - ✓ Intentos fallidos se registran
   - ✓ IP se captura correctamente
   - ✓ Usuario-Agent se almacena
   - ✓ Historial es accesible

## 🐛 Troubleshooting

### "Error de conexión a la BD"

- Verifica que MySQL está corriendo
- Comprueba las credenciales en `config/config.php`
- Asegúrate de que la BD `autenticacion` existe

### "Sesión no persiste"

- Verifica que `session.save_handler = files` en php.ini
- Comprueba permisos de carpeta de sesiones
- Revisa que cookies están habilitadas

### "Las cookies no se guardan"

- En desarrollo, COOKIE_SECURE debe ser `false`
- Verifica que no hay headers enviados antes de setcookie()
- Comprueba que el navegador acepta cookies

### "Auditoría vacía"

- Verifica que la tabla `auditoria_login` existe
- Intenta hacer login fallido varias veces
- Comprueba permisos de escritura en BD

## 📝 Notas Importantes

### Para Producción

1. Cambiar `COOKIE_SECURE` a `true` si usas HTTPS
2. Usar contraseña fuerte para MySQL
3. Configurar backup automático de BD
4. Habilitar HTTPS obligatorio
5. Aumentar `PASSWORD_OPTIONS ['cost']` a 14+
6. Usar variables de entorno para credenciales
7. Habilitar WAF (Web Application Firewall)

### Mejoras Futuras

- Autenticación de dos factores (2FA)
- OAuth2 / Google Login
- Rate limiting en login
- Encriptación de datos sensibles
- API REST
- Sistema de roles y permisos
- Confirmación de email
- Recuperación de contraseña

## 📄 Licencia

Este proyecto es de código abierto y está disponible bajo la licencia MIT.

## 📞 Soporte

Para preguntas o problemas, revisa el código comentado y los ejemplos en cada archivo.

---

**Autor**: Sistema de Autenticación PHP 8  
**Versión**: 1.0.0  
**Ultima actualización**: Febrero 2026
