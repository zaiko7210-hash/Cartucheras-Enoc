CREATE DATABASE IF NOT EXISTS tienda_mochilas;
USE tienda_mochilas;

CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) UNIQUE NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    full_name VARCHAR(100),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    description TEXT,
    price DECIMAL(10, 2) NOT NULL,
    icon VARCHAR(10),
    stock INT DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS orders (
    id INT AUTO_INCREMENT PRIMARY KEY,
    order_id VARCHAR(50) UNIQUE NOT NULL,
    user_id INT NOT NULL,
    total DECIMAL(10, 2) NOT NULL,
    status VARCHAR(50) DEFAULT 'pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id)
);

CREATE TABLE IF NOT EXISTS order_items (
    id INT AUTO_INCREMENT PRIMARY KEY,
    order_id VARCHAR(50) NOT NULL,
    product_id INT NOT NULL,
    product_name VARCHAR(255) NOT NULL,
    quantity INT NOT NULL,
    price DECIMAL(10, 2) NOT NULL,
    FOREIGN KEY (order_id) REFERENCES orders(order_id),
    FOREIGN KEY (product_id) REFERENCES products(id)
);

-- Insertar productos de ejemplo
INSERT INTO products (name, description, price, icon, stock) VALUES
('Mochila Aventurera', 'Perfecta para tus viajes y excursiones', 45.99, '🎒', 50),
('Mochila Urbana', 'Diseño moderno para el día a día', 39.99, '🎒', 75),
('Mochila Deportiva', 'Ideal para el gimnasio y deportes', 42.99, '🏃', 60),
('Mochila Escolar', 'Espaciosa y cómoda para estudiantes', 35.99, '📚', 100),
('Mochila Premium', 'Materiales de lujo y diseño exclusivo', 89.99, '👑', 25),
('Mochila Compacta', 'Ligera y práctica para uso diario', 29.99, '🎒', 80);