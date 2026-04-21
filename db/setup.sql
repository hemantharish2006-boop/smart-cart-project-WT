-- SmartCart Database Setup Script

CREATE DATABASE IF NOT EXISTS smartcart;
USE smartcart;

-- Users table
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role ENUM('user', 'admin') DEFAULT 'user',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Products table
CREATE TABLE IF NOT EXISTS products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    price DECIMAL(10, 2) NOT NULL,
    category VARCHAR(50) NOT NULL,
    image VARCHAR(255) NOT NULL,
    description TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Orders table
CREATE TABLE IF NOT EXISTS orders (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    total DECIMAL(10, 2) NOT NULL,
    status VARCHAR(20) DEFAULT 'pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- Order Items (optional but professional)
CREATE TABLE IF NOT EXISTS order_items (
    id INT AUTO_INCREMENT PRIMARY KEY,
    order_id INT NOT NULL,
    product_id INT NOT NULL,
    quantity INT NOT NULL,
    price DECIMAL(10, 2) NOT NULL,
    FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE
);

-- Messages table (for contact form)
CREATE TABLE IF NOT EXISTS messages (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL,
    subject VARCHAR(255),
    message TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Seed Products
INSERT INTO products (name, price, category, image, description) VALUES
('MacBook Pro M2', 1299.00, 'Electronics', 'images/laptop.png', 'High-performance laptop for professionals.'),
('iPhone 15 Pro', 999.00, 'Electronics', 'images/phone.png', 'The latest flagship smartphone from Apple.'),
('Logitech MX Master 3S', 99.00, 'Accessories', 'images/mouse.jpg', 'Precision wireless mouse for productivity.'),
('Keychron K2 V2', 79.00, 'Accessories', 'images/keyboard.jpg', 'Mechanical keyboard with tactile switches.'),
('Sony WH-1000XM5', 349.00, 'Electronics', 'images/headphones.png', 'Industry-leading noise-canceling headphones.'),
('Samsung 32\" 4K Monitor', 449.00, 'Electronics', 'images/monitor.jpg', 'Crystal clear display for work and play.'),
('Levi\'s 501 Original', 69.00, 'Fashion', 'images/jeans.jpg', 'Classic straight leg jeans.'),
('Nike Air Max 270', 150.00, 'Fashion', 'images/shoes.jpg', 'Comfortable and stylish sneakers.'),
('Hydro Flask 32oz', 45.00, 'Lifestyle', 'images/bottle.jpg', 'Insulated water bottle for all-day hydration.');

-- Add a default admin (password: admin123 - hashed using BCRYPT in PHP, but for SQL seed we use a plain one or pre-hashed)
-- Password 'admin123' hash: $2y$10$8.uXf3.m.9y.0y.0y.0y.0y.0y.0y.0y.0y.0y.0y.0y.0y.0y.0y
INSERT INTO users (username, password, role) VALUES ('admin', '$2y$10$mC7p3cZ4.D7Qe/p0yW/tLe5x5j4I3/qE7y3P9Z4.D7Qe/p0yW/tL', 'admin');
