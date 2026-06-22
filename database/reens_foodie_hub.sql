CREATE DATABASE IF NOT EXISTS reens_foodie_hub CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE reens_foodie_hub;

DROP TABLE IF EXISTS deliveries;
DROP TABLE IF EXISTS payments;
DROP TABLE IF EXISTS order_items;
DROP TABLE IF EXISTS orders;
DROP TABLE IF EXISTS menu_items;
DROP TABLE IF EXISTS categories;
DROP TABLE IF EXISTS customers;
DROP TABLE IF EXISTS users;

CREATE TABLE users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  full_name VARCHAR(120) NOT NULL,
  username VARCHAR(60) NOT NULL UNIQUE,
  email VARCHAR(120) NOT NULL UNIQUE,
  phone VARCHAR(30),
  password VARCHAR(255) NOT NULL,
  role ENUM('admin','manager','cashier','kitchen','delivery','customer') NOT NULL DEFAULT 'customer',
  address VARCHAR(255),
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE customers (
  id INT AUTO_INCREMENT PRIMARY KEY,
  customer_no VARCHAR(20) NOT NULL UNIQUE,
  user_id INT NULL,
  full_name VARCHAR(120) NOT NULL,
  phone VARCHAR(30) NOT NULL,
  email VARCHAR(120),
  address VARCHAR(255),
  reg_date DATE NOT NULL,
  FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB;

CREATE TABLE categories (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(80) NOT NULL,
  icon VARCHAR(10) DEFAULT '🍽'
) ENGINE=InnoDB;

CREATE TABLE menu_items (
  id INT AUTO_INCREMENT PRIMARY KEY,
  food_id VARCHAR(20) NOT NULL UNIQUE,
  category_id INT,
  food_name VARCHAR(120) NOT NULL,
  description TEXT,
  price DECIMAL(10,2) NOT NULL,
  image VARCHAR(150),
  availability ENUM('available','unavailable') DEFAULT 'available',
  featured TINYINT(1) DEFAULT 0,
  rating DECIMAL(2,1) DEFAULT 4.5,
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE SET NULL
) ENGINE=InnoDB;

CREATE TABLE orders (
  id INT AUTO_INCREMENT PRIMARY KEY,
  order_no VARCHAR(30) NOT NULL UNIQUE,
  customer_id INT NULL,
  user_id INT NULL,
  customer_name VARCHAR(120) NOT NULL,
  phone VARCHAR(30) NOT NULL,
  delivery_address VARCHAR(255),
  order_type VARCHAR(30) DEFAULT 'Delivery',
  order_status ENUM('pending','paid','preparing','out_for_delivery','delivered','cancelled') DEFAULT 'pending',
  total_amount DECIMAL(10,2) NOT NULL,
  delivery_fee DECIMAL(10,2) DEFAULT 0,
  packaging_fee DECIMAL(10,2) DEFAULT 0,
  payment_status ENUM('pending','paid','failed') DEFAULT 'pending',
  payment_method VARCHAR(50),
  notes TEXT,
  order_date DATETIME DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (customer_id) REFERENCES customers(id) ON DELETE SET NULL,
  FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB;

CREATE TABLE order_items (
  id INT AUTO_INCREMENT PRIMARY KEY,
  order_id INT NOT NULL,
  menu_item_id INT NULL,
  food_name VARCHAR(120) NOT NULL,
  price DECIMAL(10,2) NOT NULL,
  quantity INT NOT NULL,
  subtotal DECIMAL(10,2) NOT NULL,
  FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE,
  FOREIGN KEY (menu_item_id) REFERENCES menu_items(id) ON DELETE SET NULL
) ENGINE=InnoDB;

CREATE TABLE payments (
  id INT AUTO_INCREMENT PRIMARY KEY,
  payment_no VARCHAR(30) NOT NULL UNIQUE,
  order_id INT NOT NULL,
  amount_paid DECIMAL(10,2) NOT NULL,
  method VARCHAR(50) NOT NULL,
  transaction_code VARCHAR(80),
  payment_status ENUM('pending','paid','failed') DEFAULT 'pending',
  payment_date DATETIME DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE deliveries (
  id INT AUTO_INCREMENT PRIMARY KEY,
  order_id INT NOT NULL,
  rider_name VARCHAR(120) DEFAULT 'Not assigned',
  delivery_status ENUM('waiting','assigned','out_for_delivery','delivered') DEFAULT 'waiting',
  delivery_location VARCHAR(255),
  estimated_minutes INT DEFAULT 30,
  delivered_at DATETIME NULL,
  FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE
) ENGINE=InnoDB;

INSERT INTO users(full_name,username,email,phone,password,role,address,created_at) VALUES
('System Administrator','admin','admin@reensfoodiehub.co.ke','0700000001','$2y$12$LUg1s0I8uO6YecJnprCYIOLLsE80iYuG54Kx9rU1yYGI/q9jmK81m','admin','Nairobi',NOW()),
('Restaurant Manager','manager','manager@reensfoodiehub.co.ke','0700000002','$2y$12$5sxJdXwpoTS9bT32oGtTB.GL38TieT3FBYooDVkepEd7eA24xypQq','manager','Nairobi',NOW()),
('Main Cashier','cashier','cashier@reensfoodiehub.co.ke','0700000003','$2y$12$7G5ee9kX3ZRflaZvIgM6nOlrcp/vt6eawUFWAtLKZ4HTbzs0itTFS','cashier','Nairobi',NOW()),
('Kitchen Staff','kitchen','kitchen@reensfoodiehub.co.ke','0700000004','$2y$12$Juhjsu4NuZNt0JmcHjq0b.aX7ZcNAKZvsAsg3giYyZyCl.Bp.GAce','kitchen','Nairobi',NOW()),
('Delivery Rider','delivery','delivery@reensfoodiehub.co.ke','0700000005','$2y$12$VAUXW4bkWSVE3/b2nE8aEOggbI57mjjF0dwuR1BoRKHnwDOb77Yhu','delivery','Nairobi',NOW()),
('Kevin Otieno','customer','customer@example.com','0700123456','$2y$12$DbvgZ7AVfVXIIENeZ2zFCOzKcMt4UjyKSPdGvf1/n5I7gGDAmuoCe','customer','Westlands, Waiyaki Way, Nairobi',NOW());

INSERT INTO customers(customer_no,user_id,full_name,phone,email,address,reg_date) VALUES
('RF001',6,'Kevin Otieno','0700123456','customer@example.com','Westlands, Waiyaki Way, Nairobi',CURDATE()),
('RF002',NULL,'Mary Wanjiku','0712344321','mary@example.com','Machakos',CURDATE()),
('RF003',NULL,'Diana Moraa','0722000111','diana@example.com','Nairobi',CURDATE());

INSERT INTO categories(name,icon) VALUES
('Chicken','🍗'),('Burgers','🍔'),('Pizza','🍕'),('Rice Dishes','🍚'),('Sides','🍟'),('Drinks','🥤'),('Desserts','🍰');

INSERT INTO menu_items(food_id,category_id,food_name,description,price,image,availability,featured,rating,created_at) VALUES
('FD001',1,'6pcs Fried Chicken','Crispy, golden and juicy fried chicken seasoned with our signature blend of spices.',1100,'product-fried-chicken.jpg','available',1,4.9,NOW()),
('FD002',2,'Chicken Burger Combo','Juicy chicken burger served with fries and a chilled drink.',650,'chicken-burger.jpg','available',1,4.7,NOW()),
('FD003',3,'Meaty Lover''s Pizza','Delicious pizza topped with chicken, beef, cheese and fresh vegetables.',1200,'meaty-pizza.jpg','available',1,4.6,NOW()),
('FD004',4,'Chicken Biryani','Aromatic rice dish cooked with tender chicken and rich spices.',750,'chicken-biryani.jpg','available',1,4.8,NOW()),
('FD005',4,'Beef Pilau','Aromatic pilau rice served with tender beef pieces and salad.',700,'beef-pilau.jpg','available',0,4.6,NOW()),
('FD006',5,'Chapati','Soft and fluffy chapatis freshly prepared for every order.',150,'chapati.jpg','available',0,4.5,NOW()),
('FD007',6,'Coca Cola 500ml','Ice cold Coca-Cola to refresh your meal.',120,'coca-cola.jpg','available',0,4.4,NOW()),
('FD008',6,'Strawberry Smoothie','Creamy strawberry smoothie made with fresh fruit.',300,'strawberry-smoothie.jpg','available',0,4.7,NOW()),
('FD009',7,'Chocolate Lava Cake','Warm chocolate dessert with a soft melted center.',350,'chocolate-cake.jpg','available',0,4.8,NOW()),
('FD010',5,'Loaded Fries','Crispy fries topped with sauce, cheese and herbs.',350,'loaded-fries.jpg','available',0,4.5,NOW()),
('FD011',2,'Chicken Wrap','Grilled chicken wrap with vegetables and special sauce.',450,'chicken-wrap.jpg','available',0,4.4,NOW()),
('FD012',5,'Masala Chips','Spicy masala chips cooked with a rich tomato sauce.',200,'masala-chips.jpg','available',0,4.3,NOW()),
('FD013',5,'Samosa Plate','Crunchy samosas served hot with a sweet chili dip.',250,'samosa.jpg','available',0,4.2,NOW()),
('FD014',6,'Fanta Orange 500ml','Cold orange soda served with meals.',120,'fanta.jpg','available',0,4.3,NOW()),
('FD015',6,'Sprite 500ml','Cold lemon-lime soda for refreshment.',120,'sprite.jpg','available',0,4.3,NOW());

INSERT INTO orders(order_no,customer_id,user_id,customer_name,phone,delivery_address,order_type,order_status,total_amount,delivery_fee,packaging_fee,payment_status,payment_method,notes,order_date) VALUES
('RFH-001',1,6,'Kevin Otieno','0700123456','Westlands, Nairobi','Delivery','preparing',3490,150,50,'paid','M-Pesa','Ring bell at gate A',NOW() - INTERVAL 1 HOUR),
('RFH-002',2,NULL,'Mary Wanjiku','0712344321','Machakos Town','Delivery','delivered',1850,150,50,'paid','Cash',NULL,NOW() - INTERVAL 1 DAY);

INSERT INTO order_items(order_id,menu_item_id,food_name,price,quantity,subtotal) VALUES
(1,1,'6pcs Fried Chicken',1100,1,1100),(1,3,'Meaty Lover''s Pizza',1200,1,1200),(1,4,'Chicken Biryani',750,1,750),(1,7,'Coca Cola 500ml',120,2,240),
(2,2,'Chicken Burger Combo',650,2,1300),(2,7,'Coca Cola 500ml',120,2,240),(2,6,'Chapati',150,1,150);

INSERT INTO payments(payment_no,order_id,amount_paid,method,transaction_code,payment_status,payment_date) VALUES
('PAY001',1,3490,'M-Pesa','TX123456','paid',NOW() - INTERVAL 1 HOUR),('PAY002',2,1850,'Cash','CASH001','paid',NOW() - INTERVAL 1 DAY);

INSERT INTO deliveries(order_id,rider_name,delivery_status,delivery_location,estimated_minutes,delivered_at) VALUES
(1,'Samuel Rider','assigned','Westlands, Nairobi',30,NULL),(2,'Samuel Rider','delivered','Machakos Town',0,NOW() - INTERVAL 23 HOUR);
