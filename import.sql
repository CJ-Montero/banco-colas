-- Base de datos: banco_colas
CREATE DATABASE IF NOT EXISTS banco_colas CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE banco_colas;

-- Tabla de usuarios
CREATE TABLE usuarios (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    rol ENUM('admin','cajero','cliente') DEFAULT 'cliente',
    creado_en TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Tabla de servicios (Caja, Plataforma, Preferencial)
CREATE TABLE servicios (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(50) NOT NULL,
    prefijo CHAR(1) NOT NULL UNIQUE
);

-- Tabla de turnos
CREATE TABLE turnos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    numero VARCHAR(10) NOT NULL UNIQUE,
    servicio_id INT NOT NULL,
    estado ENUM('espera','llamado','atendido','ausente') DEFAULT 'espera',
    cajero_id INT NULL,
    creado_en TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (servicio_id) REFERENCES servicios(id),
    FOREIGN KEY (cajero_id) REFERENCES usuarios(id)
);

-- Datos iniciales
INSERT INTO servicios (nombre, prefijo) VALUES 
('Caja General', 'A'),
('Plataforma', 'B'),
('Preferencial', 'C');

INSERT INTO usuarios (nombre, email, password, rol) VALUES
('Administrador', 'admin@banco.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin'), -- pass: admin123
('Cajero 1', 'cajero1@banco.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'cajero'), -- pass: cajero123
('Cliente Prueba', 'cliente@banco.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'cliente'); -- pass: 123456