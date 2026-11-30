CREATE DATABASE IF NOT EXISTS inventario_poo CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE inventario_poo;
CREATE TABLE IF NOT EXISTS productos (
 id INT AUTO_INCREMENT PRIMARY KEY,
 tipo ENUM('Electronico','Alimento','Ropa') NOT NULL,
 nombre VARCHAR(120) NOT NULL,
 precio DECIMAL(10,2) NOT NULL,
 cantidad INT NOT NULL DEFAULT 0,
 marca VARCHAR(100) NULL, garantia_meses INT NULL,
 fecha_caducidad DATE NULL, talla VARCHAR(30) NULL, material VARCHAR(80) NULL,
 creado_en TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
 INDEX idx_tipo(tipo), INDEX idx_nombre(nombre)
) ENGINE=InnoDB;
INSERT INTO productos(tipo,nombre,precio,cantidad,marca,garantia_meses)
SELECT 'Electronico','Laptop de prueba',12500,4,'Lenovo',12
WHERE NOT EXISTS(SELECT 1 FROM productos WHERE nombre='Laptop de prueba');
INSERT INTO productos(tipo,nombre,precio,cantidad,fecha_caducidad)
SELECT 'Alimento','Leche entera',28.50,20,'2027-02-15'
WHERE NOT EXISTS(SELECT 1 FROM productos WHERE nombre='Leche entera');
INSERT INTO productos(tipo,nombre,precio,cantidad,talla,material)
SELECT 'Ropa','Playera básica',199,15,'M','Algodón'
WHERE NOT EXISTS(SELECT 1 FROM productos WHERE nombre='Playera básica');
