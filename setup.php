<?php
// setup.php - Ejecutar UNA SOLA VEZ para crear la base de datos
// Después de ejecutarlo, elimina este archivo

header('Content-Type: text/html; charset=utf-8');

error_reporting(E_ALL);
ini_set('display_errors', 1);

$host = getenv('DB_HOST') ?: getenv('MYSQLHOST') ?: 'localhost';
$user = getenv('DB_USER') ?: getenv('MYSQLUSER') ?: 'root';
$pass = getenv('DB_PASS') ?: getenv('MYSQLPASSWORD') ?: '';
$port = (int) (getenv('DB_PORT') ?: getenv('MYSQLPORT') ?: 3306);

// Conectar sin especificar base de datos
$conexion = @new mysqli($host, $user, $pass, '', $port);

if ($conexion->connect_error) {
    die("<h1>❌ Error de conexión:</h1><p>" . htmlspecialchars($conexion->connect_error) . "</p><p>Host: $host:$port</p>");
}

echo "<h1>Creando base de datos...</h1>";
echo "<pre>";

// SQL para crear todo
$sql = "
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
('Administrador', 'misael', '\$2y\$10\$C0aJwHcKaH5Y3vVg3ZZqNufQz6xA6aDx2D6J0W7h9s3c0cLrV82Pa', 'admin'),
('Usuario Demo', 'usuario', '\$2y\$10\$7XcDq0Z6gB2M6eYhI1l0m.N6f6R5L7y3vA0dz9R6zJ0Q3sKf2Hnq', 'user');

INSERT INTO ventas (usuario_id, producto, monto) VALUES
(1, 'Laptop', 12999.99),
(2, 'Mouse', 499.50),
(2, 'Teclado', 799.00);
";

$statements = array_filter(array_map('trim', explode(';', $sql)));

foreach ($statements as $statement) {
    if (!empty($statement)) {
        if ($conexion->query($statement)) {
            echo "✅ " . substr($statement, 0, 50) . "...\n";
        } else {
            echo "⚠️ " . substr($statement, 0, 50) . "... (puede estar bien si ya existe)\n";
        }
    }
}

$conexion->close();

echo "</pre>";
echo "<h2>✅ Base de datos creada exitosamente!</h2>";
echo "<p><strong>Ahora:</strong></p>";
echo "<ol>";
echo "<li>Elimina este archivo (setup.php) del servidor</li>";
echo "<li>Ve a <a href='login.php'>login.php</a></li>";
echo "<li>Inicia sesión con:<br>";
echo "   Usuario: <strong>misael</strong><br>";
echo "   Contraseña: <strong>4444</strong>";
echo "</li>";
echo "</ol>";
?>
