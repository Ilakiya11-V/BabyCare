CREATE DATABASE IF NOT EXISTS babycare;
USE babycare;

CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(100),
    email VARCHAR(100) UNIQUE,
    password VARCHAR(255)
);

CREATE TABLE IF NOT EXISTS products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    product_name VARCHAR(100),
    price INT,
    image VARCHAR(255),
    category VARCHAR(100),
    description TEXT
);

CREATE TABLE IF NOT EXISTS cart (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT,
    product_id INT,
    quantity INT DEFAULT 1
);

CREATE TABLE IF NOT EXISTS orders (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT,
    name VARCHAR(100),
    phone VARCHAR(20),
    address TEXT,
    city VARCHAR(100),
    pincode VARCHAR(10),
    payment_method VARCHAR(50),
    total INT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

INSERT INTO products(product_name, price, image, category, description) VALUES
('Baby Diapers',     450,  'images/diapers.jpg',   'Essentials', 'Soft and comfortable diapers for your baby.'),
('Feeding Bottles',  250,  'images/bottles.jpg',   'Feeding',    'BPA-free feeding bottles for newborns.'),
('Baby Clothes',     799,  'images/clothes.jpg',   'Clothing',   'Soft cotton clothes for babies 0-12 months.'),
('Baby Shampoo',     199,  'images/shampoo.jpg',   'Bath Care',  'Gentle tear-free baby shampoo.'),
('Baby Soap',        149,  'images/soap.jpg',       'Bath Care',  'Mild moisturizing soap for sensitive skin.'),
('Baby Lotion',      299,  'images/lotion.jpg',     'Skin Care',  'Nourishing lotion to keep skin soft.'),
('Baby Oil',         199,  'images/oil.jpg',        'Skin Care',  'Pure baby oil for massage and care.'),
('Baby Wipes',       180,  'images/wipes.jpg',      'Essentials', 'Gentle wet wipes for daily use.'),
('Baby Food',        350,  'images/food.jpg',       'Feeding',    'Nutritious organic baby food.'),
('Baby Blanket',     599,  'images/blanket.jpg',    'Clothing',   'Warm and cozy blanket for babies.'),
('Baby Towels',      399,  'images/towels.jpg',     'Bath Care',  'Super soft hooded baby towels.'),
('Baby Sippers',     220,  'images/sippers.jpg',    'Feeding',    'Spill-proof sippers for toddlers.'),
('Baby Beds',        2999, 'images/beds.jpg',       'Furniture',  'Safe and comfortable baby crib.'),
('Baby Chairs',      1499, 'images/chairs.jpg',     'Furniture',  'Adjustable high chair for feeding.'),
('Baby Organizer',   899,  'images/organizer.jpg',  'Furniture',  'Multi-pocket organizer for baby essentials.');
