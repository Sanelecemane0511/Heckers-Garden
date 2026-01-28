-- STEP 2 – EXPANDED DATABASE
CREATE DATABASE IF NOT EXISTS heckers_db;
USE heckers_db;

-- USERS
CREATE TABLE users (
    user_id INT AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(100) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    password_hash VARCHAR(255) NOT NULL,
    role ENUM('customer','admin') DEFAULT 'customer',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- CATEGORIES
CREATE TABLE categories (
    category_id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(50) NOT NULL
);

-- PRODUCTS
CREATE TABLE products (
    product_id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    description TEXT,
    price DECIMAL(10,2) NOT NULL,
    stock INT DEFAULT 0,
    image VARCHAR(255),
    category_id INT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (category_id) REFERENCES categories(category_id)
);

-- PROMOTIONS
CREATE TABLE promotions (
    promo_id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(100) NOT NULL,
    description TEXT,
    discount_percent INT,
    start_date DATE,
    end_date DATE,
    image VARCHAR(255)
);

-- EVENTS
CREATE TABLE events (
    event_id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(100) NOT NULL,
    description TEXT,
    event_date DATETIME,
    location VARCHAR(255),
    max_seats INT,
    image VARCHAR(255)
);

-- EVENT REGISTRATIONS
CREATE TABLE event_registrations (
    reg_id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT,
    event_id INT,
    registered_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(user_id),
    FOREIGN KEY (event_id) REFERENCES events(event_id)
);

-- ORDERS
CREATE TABLE orders (
    order_id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT,
    total_amount DECIMAL(10,2),
    order_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    status ENUM('pending','completed','cancelled') DEFAULT 'pending',
    FOREIGN KEY (user_id) REFERENCES users(user_id)
);

-- ORDER ITEMS
CREATE TABLE order_items (
    item_id INT AUTO_INCREMENT PRIMARY KEY,
    order_id INT,
    product_id INT,
    quantity INT,
    price DECIMAL(10,2),
    FOREIGN KEY (order_id) REFERENCES orders(order_id),
    FOREIGN KEY (product_id) REFERENCES products(product_id)
);

-- CART (DB BACK-UP)
CREATE TABLE cart (
    cart_id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT,
    product_id INT,
    quantity INT,
    added_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(user_id),
    FOREIGN KEY (product_id) REFERENCES products(product_id)
);

INSERT INTO categories (name) VALUES
('Indoor Plants'),('Outdoor Plants'),('Succulents & Cacti'),('Herbs'),('Garden Tools'),
('Fertilizers'),('Pots & Planters'),('Garden Decor'),('Seeds'),('Pet-Friendly Plants');

-- SAMPLE USERS (password = 123456)
INSERT INTO users (full_name,email,password_hash,role) VALUES
('Admin One','admin@heckers.za','$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi','admin'),
('Sanele Cemane','20232788@student.za','$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi','admin'),
('Tiaan Bezuidenhout','tiaan@heckers.za','$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi','admin'),
('Jane Doe','jane@mail.com','$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi','customer'),
('John Smith','john@mail.com','$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi','customer');

INSERT INTO products (name,description,price,stock,image,category_id) VALUES
('Monstera Deliciosa','Iconic split-leaf indoor plant.',120.00,15,'monstera.jpg',1),
('Snake Plant','Air-purifying & low-light tolerant.',65.00,20,'snake.jpg',1),
('Rose Bush – Red','Fragrant outdoor rose bush.',85.00,12,'rose.jpg',2),
('Lavender Plant','Outdoor aromatic herb.',45.00,18,'lavender.jpg',2),
('Echeveria Mix','Colourful rosette succulents.',55.00,25,'echeveria.jpg',3),
('Golden Barrel Cactus','Classic spherical cactus.',70.00,10,'barrel-cactus.jpg',3),
('Sweet Basil','Classic Italian herb.',35.00,30,'basil.jpg',4),
('Curly Parsley','Versatile culinary herb.',30.00,28,'parsley.jpg',4),
('Ergonomic Trowel','Stainless steel with grip handle.',95.00,14,'trowel.jpg',5),
('Pruning Shears','Precision carbon-steel blades.',110.00,16,'shears.jpg',5),
('Organic Compost 5 kg','Rich slow-release plant food.',75.00,40,'compost.jpg',6),
('Liquid Seaweed Feed','Boosts growth & immunity.',60.00,35,'seaweed.jpg',6),
('Ceramic Pot 15 cm','Drainage hole & saucer.',50.00,22,'pot15.jpg',7),
('Hanging Basket','Natural coco-liner 30 cm.',90.00,18,'basket.jpg',7),
('Solar Fairy Lights','Warm-white 10 m strand.',130.00,20,'fairy.jpg',8),
('Garden Gnome','Hand-painted resin figurine.',70.00,15,'gnome.jpg',8),
('Tomato Seed Pack','Heirloom variety 50 seeds.',25.00,50,'tomato-seed.jpg',9),
('Wildflower Mix','Bee-friendly blend.',30.00,45,'wildflower.jpg',9),
('Areca Palm','Non-toxic to cats & dogs.',80.00,17,'areca.jpg',10),
('Calathea Orbifolia','Striking pet-safe foliage.',95.00,13,'calathea.jpg',10);

INSERT INTO promotions (title,description,discount_percent,start_date,end_date,image) VALUES
('Spring Splash','20 % off all indoor plants.',20,'2025-11-01','2025-11-30','spring-splash.jpg'),
('Tool Tuesday','15 % off garden tools every Tue.',15,'2025-11-01','2025-11-30','tool-tue.jpg'),
('Seed Starter','Buy 2 seed packs, get 1 free.',33,'2025-11-05','2025-11-25','seed-deal.jpg'),
('Pot Paradise','10 % off every planter.',10,'2025-11-01','2025-11-20','pot-paradise.jpg'),
('Herb Week','25 % off all herb plants.',25,'2025-11-12','2025-11-18','herb-week.jpg'),
('Black-Friday-Green','30 % store-wide.',30,'2025-11-24','2025-11-25','bf-green.jpg'),
('Succulent Sunday','BOGO on selected succulents.',50,'2025-11-14','2025-11-21','succulent-sun.jpg'),
('Fertilizer Friday','Free 1 kg compost with any plant.',100,'2025-11-08','2025-11-15','fert-free.jpg'),
('Outdoor Glow','20 % off solar lighting.',20,'2025-11-01','2025-11-30','glow.jpg'),
('Pet-Safe Pack','10 % off non-toxic plants.',10,'2025-11-01','2025-11-30','pet-pack.jpg'),
('Cactus Craze','15 % off all cacti.',15,'2025-11-16','2025-11-23','cactus-craze.jpg'),
('Lavender Love','10 % off lavender range.',10,'2025-11-18','2025-11-24','lavender-love.jpg'),
('Rose Romance','12 % off rose bushes.',12,'2025-11-19','2025-11-26','rose-romance.jpg'),
('Gnome Gift','Free gnome with décor over R 200.',100,'2025-11-20','2025-11-27','gnome-gift.jpg'),
('Compost Cashback','5 % cashback on compost bags.',5,'2025-11-01','2025-11-30','compost-cb.jpg');

INSERT INTO events (title,description,event_date,location,max_seats,image) VALUES
('Gardening 101','Beginner guide to home gardening.','2025-11-20 10:00:00','Heckers Centre',30,'garden101.jpg'),
('Succulent Care','Keep your succulents thriving.','2025-11-21 14:00:00','Heckers Centre',25,'succulent-care.jpg'),
('Herb Planter Box','Plant your own herb box.','2025-11-22 09:30:00','Heckers Lawn',20,'herb-box.jpg'),
('Kidz Garden Day','Fun gardening for 6-12 yrs.','2025-11-23 11:00:00','Heckers Lawn',40,'kidz-garden.jpg'),
('Pet-Safe Plants','Non-toxic plants for pet owners.','2025-11-24 16:00:00','Heckers Centre',35,'pet-safe.jpg'),
('Composting Basics','Turn waste into garden gold.','2025-11-25 13:00:00','Heckers Centre',30,'compost-basics.jpg'),
('Outdoor Lighting','Light up your garden beautifully.','2025-11-26 18:00:00','Heckers Centre',25,'outdoor-light.jpg'),
('Winter Plant Prep','Get plants ready for winter.','2025-11-27 10:00:00','Heckers Centre',30,'winter-prep.jpg'),
('DIY Macramé Hanger','Create a bohemian plant hanger.','2025-11-28 15:00:00','Heckers Centre',20,'macrame.jpg'),
('Christmas Wreath','Make a festive wreath.','2025-11-29 10:00:00','Heckers Centre',25,'xmas-wreath.jpg'),
('Cactus Repotting','Hands-on cactus repotting.','2025-11-30 14:00:00','Heckers Centre',18,'cactus-repot.jpg'),
('Rose Pruning','Prune roses for spring bloom.','2025-12-01 09:00:00','Heckers Lawn',25,'rose-prune.jpg'),
('Indoor Plant Styling','Styling plants for interiors.','2025-12-02 17:00:00','Heckers Centre',30,'plant-style.jpg'),
('Bee-Friendly Garden','Attract pollinators to your garden.','2025-12-03 11:00:00','Heckers Lawn',35,'bee-friendly.jpg'),
('Soil Health Masterclass','Understand soil pH & nutrients.','2025-12-04 13:00:00','Heckers Centre',30,'soil-health.jpg');