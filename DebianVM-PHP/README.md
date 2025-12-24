# Sistema MVC Simple - Login y Registro

Sistema sencillo de autenticación con arquitectura MVC en PHP.

## Estructura del Proyecto

```
DebianVM-PHP/
├── auth/
│   └── register.php          # Formulario de registro
├── config/
│   └── db.php               # Configuración de base de datos
├── controller/
│   ├── loginController.php   # Controlador de login
│   ├── registerController.php # Controlador de registro
│   └── logoutController.php  # Controlador de logout
├── models/
│   └── user.php             # Modelo de usuario
├── index.php                # Página de login (entrada principal)
├── dashboard.php            # Dashboard (requiere autenticación)
└── database.sql             # Script SQL para crear la tabla
```

## Configuración

### 1. Base de Datos

Ejecuta el archivo `database.sql` en tu base de datos MySQL:

```bash
mysql -u phpuser -p vm_debian < database.sql
```

O manualmente:

```sql
CREATE TABLE IF NOT EXISTS usuario (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
```

### 2. Configuración de Conexión

La configuración de la base de datos está en `config/db.php`:

- **Usuario:** phpuser
- **Contraseña:** admin
- **Base de datos:** vm_debian
- **Host:** localhost

## Flujo de la Aplicación

1. **Inicio (`index.php`):**

   - Si no estás autenticado, muestra el formulario de login
   - Si ya estás autenticado, redirige al dashboard

2. **Registro (`auth/register.php`):**

   - Formulario para crear nueva cuenta
   - Al registrarse, inicia sesión automáticamente y redirige al dashboard

3. **Dashboard (`dashboard.php`):**
   - Muestra información del usuario autenticado
   - Protegido: solo accesible si has iniciado sesión
   - Opción para cerrar sesión

## Características de Seguridad

- ✅ Contraseñas hasheadas con `password_hash()`
- ✅ Verificación segura con `password_verify()`
- ✅ Sesiones PHP para mantener autenticación
- ✅ Protección de rutas (dashboard requiere autenticación)
- ✅ Validación de formularios con `required`
- ✅ Escape de HTML con `htmlspecialchars()`

## Uso

### Registrar un nuevo usuario:

1. Ir a `index.php`
2. Click en "Regístrate aquí"
3. Llenar el formulario (nombre, email, password)
4. Automáticamente serás redirigido al dashboard

### Iniciar sesión:

1. Ir a `index.php`
2. Ingresar email y password
3. Click en "Iniciar Sesión"
4. Serás redirigido al dashboard

### Cerrar sesión:

1. Desde el dashboard, click en "Cerrar Sesión"
2. Serás redirigido al login

## Tecnologías Utilizadas

- PHP 7.4+
- MySQL/MariaDB
- PDO para conexión a base de datos
- Sesiones PHP
- Password hashing nativo de PHP
