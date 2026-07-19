-- Script de Creación de Base de Datos y Tablas para Tech & Soporte
CREATE DATABASE IF NOT EXISTS db_inventario CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE db_inventario;

-- Tabla de Usuarios
CREATE TABLE IF NOT EXISTS usuarios (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL,
    usuario VARCHAR(50) NOT NULL UNIQUE,
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    fecha_registro DATETIME DEFAULT CURRENT_TIMESTAMP
);

-- Tabla de Productos
CREATE TABLE IF NOT EXISTS productos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(150) NOT NULL,
    categoria VARCHAR(50) NOT NULL,
    cantidad INT NOT NULL DEFAULT 0,
    precio DECIMAL(10,2) NOT NULL DEFAULT 0.00,
    fecha_creacion DATETIME DEFAULT CURRENT_TIMESTAMP
);

-- Usuario por defecto (usuario: admin, contraseña: admin123)
-- Hash generado con PASSWORD_DEFAULT
INSERT IGNORE INTO usuarios (id, nombre, usuario, email, password) 
VALUES (1, 'Administrador', 'admin', 'admin@techsoporte.com', '$2y$10$e0MYzXyjpJS7Pd0RVvHwHe11.7.g7V35Jp6w87q4G211d0R0H22m2');

-- Productos de muestra
INSERT IGNORE INTO productos (id, nombre, categoria, cantidad, precio) VALUES
(1, 'Disco Duro SSD 1TB NVMe', 'Hardware', 15, 89.99),
(2, 'Memoria RAM DDR4 16GB 3200MHz', 'Hardware', 8, 45.50),
(3, 'Mouse Inalámbrico Ergonómico', 'Periférico', 3, 22.00),
(4, 'Teclado Mecánico RGB', 'Periférico', 12, 65.00),
(5, 'Mantenimiento Preventivo PC', 'Soporte/Reparación', 20, 30.00),
(6, 'Formateo e Instalación de OS', 'Soporte/Reparación', 2, 25.00);
