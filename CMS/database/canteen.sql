-- Canteen Management System (CMS) Database Schema

-- Table for user registration
CREATE TABLE IF NOT EXISTS userRegister (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    phone VARCHAR(15) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL
);

-- Table for food products
CREATE TABLE IF NOT EXISTS products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    price DECIMAL(10, 2) NOT NULL,
    image VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Table for customer orders
CREATE TABLE IF NOT EXISTS orders (
    id INT AUTO_INCREMENT PRIMARY KEY,
    customer_name VARCHAR(255) NOT NULL,
    customer_phone VARCHAR(20) NOT NULL,
    items TEXT NOT NULL, -- Legacy column, now using order_items table
    total_price DECIMAL(10, 2) NOT NULL,
    payment_method VARCHAR(50) DEFAULT 'COD',
    payment_status VARCHAR(50) DEFAULT 'Amount yet to be paid',
    status VARCHAR(50) DEFAULT 'started_cooking',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Table for individual items in an order
CREATE TABLE IF NOT EXISTS order_items (
    id INT AUTO_INCREMENT PRIMARY KEY,
    order_id INT NOT NULL,
    item_name VARCHAR(255) NOT NULL,
    item_price DECIMAL(10, 2) NOT NULL,
    item_qty INT NOT NULL,
    FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE
);

-- Initial product data
INSERT IGNORE INTO products (name, price, image) VALUES 
('Idli', 10.00, 'images/idli.jpg'),
('Dosa', 10.00, 'images/dosa.jpg'),
('Pongal', 10.00, 'images/pongal.jpg'),
('Poori', 10.00, 'images/poori.jpg'),
('Biriyani', 10.00, 'images/biriyani.jpg'),
('Parotta', 10.00, 'images/parotta.jpg'),
('Chicken Rice', 10.00, 'images/chicken rice.jpg'),
('Ice Cream', 10.00, 'images/icecream.jpg'),
('Tea', 10.00, 'images/tea.jpg'),
('Coffee', 10.00, 'images/coffee.jpg'),
('Coconut Payasam', 10.00, 'images/coco-payasam.jpg');
