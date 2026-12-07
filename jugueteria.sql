-- Script de la base de datos de la juguetería (MariaDB / XAMPP)
-- ATENCIÓN: borra la base de datos "jugueteria" si ya existe y la vuelve a crear.
SET NAMES utf8mb4;

DROP DATABASE IF EXISTS jugueteria;
CREATE DATABASE jugueteria CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE jugueteria;

CREATE TABLE usuario (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role VARCHAR(20) NOT NULL DEFAULT 'ROLE_USER'
) ENGINE = InnoDB;

CREATE TABLE categoria (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(50) NOT NULL,
    num_juguetes INT NOT NULL DEFAULT 0
) ENGINE = InnoDB;

CREATE TABLE juguete (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL,
    descripcion VARCHAR(255) NOT NULL,
    precio DECIMAL(8, 2) NOT NULL,
    categoria INT NOT NULL,
    imagen VARCHAR(100) NULL,
    FOREIGN KEY (categoria) REFERENCES categoria (id)
) ENGINE = InnoDB;

CREATE TABLE tienda (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL,
    direccion VARCHAR(200) NOT NULL,
    imagen VARCHAR(100) NULL
) ENGINE = InnoDB;

-- Usuarios de prueba: admin / admin  y  lucia / usuario123
INSERT INTO usuario (username, password, role) VALUES
    ('admin', '$2y$10$Tz2ObMNZ.r.B7tka8WBMXOGauq9StwJWKkPumS6BW9qInbYZv.3Ee', 'ROLE_ADMIN'),
    ('lucia', '$2y$10$P574mE3fO6N3tvoFcRcayeKSscwFqYQRgV6hJkpj06pCz4qci55li', 'ROLE_USER');

INSERT INTO categoria (id, nombre, num_juguetes) VALUES
    (1, 'Peluches', 1),
    (2, 'Construcción', 1),
    (3, 'Juegos de mesa', 1);

-- Las fotos van en public/uploads/ con estos mismos nombres
INSERT INTO juguete (nombre, descripcion, precio, categoria, imagen) VALUES
    ('Oso de peluche', 'Oso de peluche suave de 30 cm', 14.95, 1, 'ejemplo_oso.jpg'),
    ('Bloques de madera', 'Bloques de madera de colores, 50 piezas', 19.50, 2, 'ejemplo_bloques.jpg'),
    ('Parchís', 'Parchís y oca en un tablero reversible', 9.99, 3, 'ejemplo_parchis.jpg');

INSERT INTO tienda (nombre, direccion) VALUES
    ('Juguetería Centro', 'Calle Mayor 12, Madrid'),
    ('Juguetería Norte', 'Avenida del Norte 5, Bilbao');

-- Usuario de la aplicación con los permisos mínimos (ni DROP ni ALTER)
CREATE USER IF NOT EXISTS 'dwes'@'localhost' IDENTIFIED BY 'dwes';
GRANT SELECT, INSERT, UPDATE, DELETE ON jugueteria.* TO 'dwes'@'localhost';
FLUSH PRIVILEGES;
