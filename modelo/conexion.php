<?php
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

$host = getenv('DB_HOST') ?: getenv('MYSQLHOST') ?: 'localhost';
$user = getenv('DB_USER') ?: getenv('MYSQLUSER') ?: 'root';
$pass = getenv('DB_PASS') ?: getenv('MYSQLPASSWORD') ?: '';
$name = getenv('DB_NAME') ?: getenv('MYSQLDATABASE') ?: 'login';
$port = (int) (getenv('DB_PORT') ?: getenv('MYSQLPORT') ?: 3306);

// Intentar conectarse a la base de datos, si no existe, conectarse sin ella
$conexion = @new mysqli($host, $user, $pass, $name, $port);

if ($conexion->connect_error) {
    // Intentar conectarse sin la base de datos
    $conexion = new mysqli($host, $user, $pass, '', $port);
    
    if ($conexion->connect_error) {
        die("Error de conexión: " . $conexion->connect_error);
    }
    
    // Crear la base de datos
    $conexion->query("CREATE DATABASE IF NOT EXISTS `$name`");
    $conexion->select_db($name);
}

$conexion->set_charset('utf8mb4');

function inicializarBaseDeDatos($conexion): void
{
    $conexion->query("CREATE TABLE IF NOT EXISTS usuarios (
        id INT AUTO_INCREMENT PRIMARY KEY,
        nombre VARCHAR(100) NOT NULL,
        usuario VARCHAR(50) NOT NULL UNIQUE,
        password_hash VARCHAR(255) NOT NULL,
        rol ENUM('admin','user') NOT NULL DEFAULT 'user',
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");

    $conexion->query("CREATE TABLE IF NOT EXISTS ventas (
        id INT AUTO_INCREMENT PRIMARY KEY,
        usuario_id INT NOT NULL,
        producto VARCHAR(100) NOT NULL,
        monto DECIMAL(10,2) NOT NULL,
        fecha TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (usuario_id) REFERENCES usuarios(id)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");

    $result = $conexion->query("SELECT COUNT(*) AS total FROM usuarios");
    $totalUsuarios = $result->fetch_assoc()['total'];

    if ((int) $totalUsuarios === 0) {
        $conexion->prepare("INSERT INTO usuarios (nombre, usuario, password_hash, rol) VALUES (?, ?, ?, ?)")
            ->execute(['Administrador', 'misael', password_hash('4444', PASSWORD_BCRYPT), 'admin']);

        $conexion->prepare("INSERT INTO usuarios (nombre, usuario, password_hash, rol) VALUES (?, ?, ?, ?)")
            ->execute(['Usuario Demo', 'usuario', password_hash('usuario123', PASSWORD_BCRYPT), 'user']);

        $miseaelId = $conexion->query("SELECT id FROM usuarios WHERE usuario = 'misael'")->fetch_assoc()['id'];
        $userId = $conexion->query("SELECT id FROM usuarios WHERE usuario = 'usuario'")->fetch_assoc()['id'];

        $conexion->query("INSERT INTO ventas (usuario_id, producto, monto) VALUES ($miseaelId, 'Laptop', 12999.99)");
        $conexion->query("INSERT INTO ventas (usuario_id, producto, monto) VALUES ($userId, 'Mouse', 499.50)");
        $conexion->query("INSERT INTO ventas (usuario_id, producto, monto) VALUES ($userId, 'Teclado', 799.00)");
    }
}

inicializarBaseDeDatos($conexion);
