CREATE DATABASE IF NOT EXISTS spice_garden;
USE spice_garden;

CREATE TABLE categories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    slug VARCHAR(100) NOT NULL UNIQUE,
    image VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

INSERT INTO categories (name, slug) VALUES
('Starters', 'starters'),
('Main Course', 'main-course'),
('Breads', 'breads'),
('Drinks', 'drinks'),
('Desserts', 'desserts');

CREATE TABLE menu_items (
    id INT AUTO_INCREMENT PRIMARY KEY,
    category_id INT NOT NULL,
    name VARCHAR(200) NOT NULL,
    description TEXT,
    price DECIMAL(10,2) NOT NULL,
    image VARCHAR(255),
    status ENUM('available', 'unavailable') DEFAULT 'available',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE CASCADE
);

INSERT INTO menu_items (category_id, name, price) VALUES
(1, 'Paneer Tikka', 249),
(1, 'Veg Spring Roll', 179),
(1, 'Chicken Tikka', 299),
(1, 'Crispy Corn', 199),
(1, 'French Fries', 149),
(2, 'Butter Chicken', 399),
(2, 'Dal Makhani', 279),
(2, 'Shahi Paneer', 329),
(2, 'Veg Biryani', 289),
(2, 'Chicken Biryani', 379),
(3, 'Butter Naan', 49),
(3, 'Garlic Naan', 69),
(3, 'Tandoori Roti', 29),
(4, 'Coca-Cola', 60),
(4, 'Lemon Soda', 80),
(4, 'Cold Coffee', 149),
(4, 'Mango Shake', 179),
(5, 'Gulab Jamun', 99),
(5, 'Brownie with Ice Cream', 199),
(5, 'Chocolate Cake', 249);

CREATE TABLE customers (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(200) NOT NULL,
    email VARCHAR(200) UNIQUE,
    mobile VARCHAR(15) NOT NULL,
    password VARCHAR(255) NOT NULL,
    city VARCHAR(100),
    address TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

INSERT INTO customers (name, mobile, city) VALUES
('Aman Verma', '9876543210', 'Delhi'),
('Priya Singh', '9988776655', 'Noida'),
('Mohit Kumar', '9123456789', 'Ghaziabad'),
('Neha Sharma', '9012345678', 'Gurgaon'),
('Arjun Patel', '9876501234', 'Delhi');

CREATE TABLE employees (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(200) NOT NULL,
    email VARCHAR(200) UNIQUE,
    password VARCHAR(255) NOT NULL,
    role ENUM('admin', 'manager', 'chef', 'cashier', 'delivery_boy') NOT NULL,
    mobile VARCHAR(15),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

INSERT INTO employees (name, email, role, password) VALUES
('Rahul Sharma', 'admin@spicegarden.com', 'admin', MD5('admin123')),
('Ankit Kumar', 'manager@spicegarden.com', 'manager', MD5('manager123')),
('Ramesh Yadav', 'chef@spicegarden.com', 'chef', MD5('chef123')),
('Pooja Singh', 'cashier@spicegarden.com', 'cashier', MD5('cashier123')),
('Sandeep Kumar', 'delivery@spicegarden.com', 'delivery_boy', MD5('delivery123'));

CREATE TABLE orders (
    id INT AUTO_INCREMENT PRIMARY KEY,
    order_no VARCHAR(20) NOT NULL UNIQUE,
    customer_id INT,
    customer_name VARCHAR(200),
    customer_mobile VARCHAR(15),
    customer_email VARCHAR(200),
    customer_address TEXT,
    order_type ENUM('dine_in', 'delivery', 'pickup') DEFAULT 'delivery',
    table_no VARCHAR(10),
    subtotal DECIMAL(10,2) NOT NULL,
    discount DECIMAL(10,2) DEFAULT 0,
    tax DECIMAL(10,2) DEFAULT 0,
    delivery_charge DECIMAL(10,2) DEFAULT 0,
    total DECIMAL(10,2) NOT NULL,
    payment_method ENUM('cod', 'online') DEFAULT 'cod',
    payment_status ENUM('pending', 'paid') DEFAULT 'pending',
    order_status ENUM('pending', 'preparing', 'ready', 'on_the_way', 'delivered', 'cancelled') DEFAULT 'pending',
    coupon_code VARCHAR(50),
    notes TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (customer_id) REFERENCES customers(id) ON DELETE SET NULL
);

INSERT INTO orders (order_no, customer_name, subtotal, total, order_status) VALUES
('ORD001', 'Aman Verma', 678, 678, 'delivered'),
('ORD002', 'Priya Singh', 429, 429, 'preparing'),
('ORD003', 'Mohit Kumar', 899, 899, 'delivered'),
('ORD004', 'Neha Sharma', 379, 379, 'on_the_way'),
('ORD005', 'Arjun Patel', 249, 249, 'pending');

CREATE TABLE order_items (
    id INT AUTO_INCREMENT PRIMARY KEY,
    order_id INT NOT NULL,
    item_id INT,
    item_name VARCHAR(200) NOT NULL,
    quantity INT NOT NULL DEFAULT 1,
    price DECIMAL(10,2) NOT NULL,
    FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE,
    FOREIGN KEY (item_id) REFERENCES menu_items(id) ON DELETE SET NULL
);

CREATE TABLE reviews (
    id INT AUTO_INCREMENT PRIMARY KEY,
    customer_id INT,
    order_id INT,
    rating INT NOT NULL CHECK (rating BETWEEN 1 AND 5),
    comment TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (customer_id) REFERENCES customers(id) ON DELETE SET NULL,
    FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE SET NULL
);

CREATE TABLE coupons (
    id INT AUTO_INCREMENT PRIMARY KEY,
    code VARCHAR(50) NOT NULL UNIQUE,
    discount_type ENUM('percentage', 'fixed') NOT NULL,
    discount_value DECIMAL(10,2) NOT NULL,
    min_order DECIMAL(10,2) DEFAULT 0,
    max_discount DECIMAL(10,2),
    usage_limit INT DEFAULT 1,
    used_count INT DEFAULT 0,
    expiry_date DATE,
    status ENUM('active', 'inactive') DEFAULT 'active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

INSERT INTO coupons (code, discount_type, discount_value, min_order, expiry_date) VALUES
('WELCOME20', 'percentage', 20, 500, '2026-12-31'),
('SAVE100', 'fixed', 100, 1000, '2026-12-31'),
('FREEDEL', 'fixed', 50, 300, '2026-12-31');

CREATE TABLE settings (
    id INT AUTO_INCREMENT PRIMARY KEY,
    setting_key VARCHAR(100) UNIQUE NOT NULL,
    setting_value TEXT
);

INSERT INTO settings (setting_key, setting_value) VALUES
('restaurant_name', 'Spice Garden Restaurant'),
('restaurant_owner', 'Rahul Sharma'),
('restaurant_address', 'Noida, Uttar Pradesh'),
('restaurant_phone', '+91 98765 43210'),
('restaurant_email', 'contact@spicegarden.com'),
('opening_hours', '11:00 AM - 11:00 PM'),
('gst_rate', '5'),
('delivery_charge', '50'),
('free_delivery_above', '500'),
('currency', '₹');

CREATE TABLE delivery_assignments (
    id INT AUTO_INCREMENT PRIMARY KEY,
    order_id INT NOT NULL,
    delivery_boy_id INT,
    assigned_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    status ENUM('assigned', 'picked_up', 'on_the_way', 'delivered') DEFAULT 'assigned',
    FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE,
    FOREIGN KEY (delivery_boy_id) REFERENCES employees(id) ON DELETE SET NULL
);

CREATE TABLE inventory (
    id INT AUTO_INCREMENT PRIMARY KEY,
    ingredient_name VARCHAR(200) NOT NULL,
    quantity DECIMAL(10,2) NOT NULL,
    unit VARCHAR(20) DEFAULT 'kg',
    min_stock_level DECIMAL(10,2) DEFAULT 5,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

INSERT INTO inventory (ingredient_name, quantity, unit, min_stock_level) VALUES
('Chicken', 15, 'kg', 5),
('Paneer', 8, 'kg', 3),
('Rice', 25, 'kg', 10),
('Flour', 20, 'kg', 10),
('Tomato', 10, 'kg', 3),
('Onion', 12, 'kg', 3),
('Oil', 15, 'L', 5),
('Spices', 5, 'kg', 2);
