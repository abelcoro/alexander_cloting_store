DROP DATABASE IF EXISTS tienda_alexander;
CREATE DATABASE tienda_alexander;
USE tienda_alexander;

-- =====================
-- ROLES
-- =====================
CREATE TABLE roles (
    id_rol INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(50) NOT NULL
);

INSERT INTO roles (nombre) VALUES
('Administrador'),
('Vendedor'),
('Cliente');

-- =====================
-- USUARIOS
-- =====================
CREATE TABLE usuarios (
    id_usuario INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100),
    correo VARCHAR(150) UNIQUE,
    contrasena VARCHAR(255),
    id_rol INT,
    FOREIGN KEY (id_rol) REFERENCES roles(id_rol)
);

-- Administrador inicial — contraseña: admin123 (hasheada con bcrypt)
INSERT INTO usuarios (nombre, correo, contrasena, id_rol)
VALUES ('Admin', 'admin@tienda.com',
        '$2y$10$31M2f/taxzCDgj6Fn9kZ2uVG5EkmZxcivqMUlgdfRaL..nw/Zm.pe', 1);

-- =====================
-- CATEGORIAS
-- =====================
CREATE TABLE categorias (
    id_categoria INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL
);

-- =====================
-- PRODUCTOS
-- =====================
CREATE TABLE productos (
    id_producto INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(150),
    descripcion TEXT,
    talla VARCHAR(20),
    color VARCHAR(50),
    precio DECIMAL(10,2),
    stock INT,
    imagen VARCHAR(255),
    id_categoria INT,
    FOREIGN KEY (id_categoria) REFERENCES categorias(id_categoria)
);

-- =====================
-- VENTAS
-- =====================
CREATE TABLE ventas (
    id_venta INT AUTO_INCREMENT PRIMARY KEY,
    id_vendedor INT,
    fecha TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    total DECIMAL(10,2),
    estado ENUM('Completado','Anulado') DEFAULT 'Completado',
    FOREIGN KEY (id_vendedor) REFERENCES usuarios(id_usuario)
);

-- DETALLE VENTA
CREATE TABLE detalle_venta (
    id_detalle INT AUTO_INCREMENT PRIMARY KEY,
    id_venta INT,
    id_producto INT,
    cantidad INT,
    precio DECIMAL(10,2),
    subtotal DECIMAL(10,2),
    FOREIGN KEY (id_venta) REFERENCES ventas(id_venta),
    FOREIGN KEY (id_producto) REFERENCES productos(id_producto)
);

-- =====================
-- RESERVAS
-- =====================
CREATE TABLE reservas (
    id_reserva INT AUTO_INCREMENT PRIMARY KEY,
    id_cliente INT,
    fecha TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    estado ENUM('Pendiente','Pagado','Cancelado') DEFAULT 'Pendiente',
    total DECIMAL(10,2),
    FOREIGN KEY (id_cliente) REFERENCES usuarios(id_usuario)
);

-- DETALLE RESERVA
CREATE TABLE detalle_reserva (
    id_detalle INT AUTO_INCREMENT PRIMARY KEY,
    id_reserva INT,
    id_producto INT,
    cantidad INT,
    precio DECIMAL(10,2),
    subtotal DECIMAL(10,2),
    FOREIGN KEY (id_reserva) REFERENCES reservas(id_reserva),
    FOREIGN KEY (id_producto) REFERENCES productos(id_producto)
);
