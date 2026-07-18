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
