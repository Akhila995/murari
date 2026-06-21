CREATE DATABASE IF NOT EXISTS murari_db;
USE murari_db;

-- =========================
-- ADMINS
-- =========================

CREATE TABLE admins (
id INT AUTO_INCREMENT PRIMARY KEY,
fullname VARCHAR(100) NOT NULL,
email VARCHAR(100) UNIQUE NOT NULL,
password VARCHAR(255) NOT NULL,
created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- =========================
-- USERS
-- =========================

CREATE TABLE users (
id INT AUTO_INCREMENT PRIMARY KEY,
fullname VARCHAR(100) NOT NULL,
email VARCHAR(100) UNIQUE NOT NULL,
phone VARCHAR(20),
password VARCHAR(255) NOT NULL,
address TEXT,
created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- =========================
-- MENU CATEGORIES
-- =========================

CREATE TABLE menu_categories (
id INT AUTO_INCREMENT PRIMARY KEY,
category_name VARCHAR(100) NOT NULL
);

-- =========================
-- MENU ITEMS
-- =========================

CREATE TABLE menu_items (
id INT AUTO_INCREMENT PRIMARY KEY,
category_id INT NOT NULL,
item_name VARCHAR(200) NOT NULL,
description TEXT,
price DECIMAL(10,2) NOT NULL,
image VARCHAR(255),
status ENUM('Available','Unavailable') DEFAULT 'Available',
created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
FOREIGN KEY (category_id) REFERENCES menu_categories(id)
);

-- =========================
-- ORDERS
-- =========================

CREATE TABLE orders (
id INT AUTO_INCREMENT PRIMARY KEY,
user_id INT,
total_amount DECIMAL(10,2) DEFAULT 0,
order_status ENUM('Pending','Preparing','Completed','Cancelled')
DEFAULT 'Pending',
payment_status ENUM('Pending','Paid')
DEFAULT 'Pending',
order_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
FOREIGN KEY (user_id) REFERENCES users(id)
);

-- =========================
-- ORDER ITEMS
-- =========================

CREATE TABLE order_items (
id INT AUTO_INCREMENT PRIMARY KEY,
order_id INT,
menu_item_id INT,
quantity INT DEFAULT 1,
price DECIMAL(10,2),
FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE,
FOREIGN KEY (menu_item_id) REFERENCES menu_items(id)
);

-- =========================
-- RESERVATIONS
-- =========================

CREATE TABLE reservations (
id INT AUTO_INCREMENT PRIMARY KEY,
name VARCHAR(100),
phone VARCHAR(20),
email VARCHAR(100),
reservation_date DATE,
reservation_time TIME,
guests INT,
notes TEXT,
status ENUM('Pending','Confirmed','Cancelled')
DEFAULT 'Pending',
created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- =========================
-- GALLERY
-- =========================

CREATE TABLE gallery (
id INT AUTO_INCREMENT PRIMARY KEY,
title VARCHAR(200),
image VARCHAR(255),
uploaded_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- =========================
-- CONTACT MESSAGES
-- =========================

CREATE TABLE contact_messages (
id INT AUTO_INCREMENT PRIMARY KEY,
name VARCHAR(100),
email VARCHAR(100),
subject VARCHAR(200),
message TEXT,
created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- =========================
-- SETTINGS
-- =========================

CREATE TABLE settings (
id INT AUTO_INCREMENT PRIMARY KEY,
site_name VARCHAR(100),
logo VARCHAR(255),
phone VARCHAR(30),
email VARCHAR(100),
address TEXT
);

-- =========================
-- MENU CATEGORIES DATA
-- =========================

INSERT INTO menu_categories(category_name) VALUES
('Veg Biryanis'),
('Non Veg Biryanis'),
('Veg Starters'),
('Non Veg Starters'),
('Indo Chinese'),
('Veg Curries'),
('Non Veg Curries'),
('Special Rice'),
('Breads'),
('Sundries'),
('Desserts'),
('Lassi'),
('Soft Drinks');

-- =========================
-- SAMPLE MENU ITEMS
-- =========================

INSERT INTO menu_items(category_id,item_name,price) VALUES
(1,'Veg Dum Biryani',7.00),
(1,'Paneer Biryani',8.00),
(1,'Mushroom Biryani',8.00),

(2,'Chicken Dum Biryani',11.00),
(2,'Chicken 65 Biryani',10.00),
(2,'Lamb Biryani',8.00),

(3,'Paneer Majestic',8.00),
(3,'Paneer Manchurian',8.00),

(4,'Chicken 65',9.00),
(4,'Chicken Majestic',10.00),

(5,'Veg Fried Rice',7.00),
(5,'Chicken Fried Rice',8.00),

(6,'Dal Fry',8.00),
(6,'Paneer Butter Masala',9.00),

(7,'Chicken Curry',9.00),
(7,'Lamb Curry',10.00),

(8,'Jeera Rice',5.00),
(8,'Ghee Rice',5.00),

(9,'Pulka',4.00),
(9,'Parotta',4.00),

(10,'Onion Salad',1.00),
(10,'Mixed Raita',2.00),

(11,'Gulab Jamun',5.00),
(11,'Kheer',4.00),

(12,'Mango Lassi',4.00),
(12,'Sweet Lassi',3.00),

(13,'Coke',2.00),
(13,'Sprite',2.00);

-- =========================
-- DEFAULT ADMIN
-- =========================

INSERT INTO admins(fullname,email,password)
VALUES(
'Admin',
'[admin@murari.com](mailto:admin@murari.com)',
'admin123'
);

-- =========================
-- WEBSITE SETTINGS
-- =========================

INSERT INTO settings(
site_name,
phone,
email,
address
)
VALUES(
'Murari Indian Village Restaurant',
'+44 0000000000',
'[suryachandraraju18@gmail.com](mailto:suryachandraraju18@gmail.com)',
'119 Gosford Street, Coventry, CV1 5DL'
);
