# Sistema de Login - Guía de Despliegue en Railway

## Credenciales
- **Usuario admin**: misael
- **Contraseña admin**: 4444

## Paso 1: Crear la Base de Datos en Railway

1. Ve a tu panel de Railway
2. Haz clic en el servicio "MySQL-cJpD"
3. Busca el botón "Connect" (arriba a la derecha)
4. Selecciona la opción "Database" o "SQL"
5. Copia y ejecuta este comando SQL:

```sql
CREATE DATABASE IF NOT EXISTS login;
USE login;

CREATE TABLE IF NOT EXISTS usuarios (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nombre VARCHAR(100) NOT NULL,
  usuario VARCHAR(50) NOT NULL UNIQUE,
  password_hash VARCHAR(255) NOT NULL,
  rol ENUM('admin','user') NOT NULL DEFAULT 'user',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS ventas (
  id INT AUTO_INCREMENT PRIMARY KEY,
  usuario_id INT NOT NULL,
  producto VARCHAR(100) NOT NULL,
  monto DECIMAL(10,2) NOT NULL,
  fecha TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (usuario_id) REFERENCES usuarios(id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO usuarios (nombre, usuario, password_hash, rol) VALUES
('Administrador', 'misael', '$2y$10$C0aJwHcKaH5Y3vVg3ZZqNufQz6xA6aDx2D6J0W7h9s3c0cLrV82Pa', 'admin'),
('Usuario Demo', 'usuario', '$2y$10$7XcDq0Z6gB2M6eYhI1l0m.N6f6R5L7y3vA0dz9R6zJ0Q3sKf2Hnq', 'user');

INSERT INTO ventas (usuario_id, producto, monto) VALUES
(1, 'Laptop', 12999.99),
(2, 'Mouse', 499.50),
(2, 'Teclado', 799.00);
```

## Paso 2: Verificar que las Variables de Entorno están Correctas

En Railway, asegúrate de que estas variables están en el servicio "login":

```
DB_HOST = [el host de tu MySQL]
DB_USER = root
DB_PASS = [la contraseña]
DB_NAME = login
DB_PORT = 27059
MYSQLHOST = [el host de tu MySQL]
MYSQLUSER = root
MYSQLPASSWORD = [la contraseña]
MYSQLDATABASE = login
MYSQLPORT = 27059
```

## Paso 3: Acceder al Sitio

1. Copia la URL del proyecto en Railway
2. Ve a `https://tu-url/login.php`
3. Inicia sesión con:
   - Usuario: `misael`
   - Contraseña: `4444`

## Qué hace el sistema

- **Vista de Admin**: Ver todos los usuarios y todas las ventas
- **Vista de Usuario**: Ver solo sus propias ventas
- Las tablas se crean automáticamente si no existen
- Los usuarios iniciales se crean automáticamente

## Solución de problemas

Si aparece error de conexión:
1. Verifica que las variables DB_HOST, DB_USER, DB_PASS, DB_NAME están correctas
2. Verifica que la base de datos "login" existe en MySQL
3. Verifica que las tablas fueron creadas (usuarios y ventas)

## Usuarios disponibles
- admin@misael: 4444
- usuario: usuario123
