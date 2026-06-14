-- ============================================
-- Online Book Store - Database Schema
-- Run this in MySQL Workbench
-- ============================================

-- CREATE DATABASE IF NOT EXISTS online_book_store ;
-- USE online_book_store;

CREATE TABLE IF NOT EXISTS users (
    id         INT AUTO_INCREMENT PRIMARY KEY,
    name       VARCHAR(100)  NOT NULL,
    email      VARCHAR(100)  NOT NULL UNIQUE,
    password   VARCHAR(255)  NOT NULL,
    phone      VARCHAR(20)   DEFAULT NULL,
    address    TEXT          DEFAULT NULL,
    created_at TIMESTAMP     DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS admins (
    id       INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50)  NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    email    VARCHAR(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS categories (
    id   INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    slug VARCHAR(100) NOT NULL UNIQUE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS products (
    id             INT AUTO_INCREMENT PRIMARY KEY,
    category_id    INT           DEFAULT NULL,
    title          VARCHAR(200)  NOT NULL,
    author         VARCHAR(100)  DEFAULT NULL,
    description    TEXT          DEFAULT NULL,
    price          DECIMAL(10,2) NOT NULL,
    original_price DECIMAL(10,2) DEFAULT 0.00,
    image          VARCHAR(255)  DEFAULT NULL,
    stock          INT           DEFAULT 0,
    featured       TINYINT(1)    DEFAULT 0,
    created_at     TIMESTAMP     DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS orders (
    id               INT AUTO_INCREMENT PRIMARY KEY,
    user_id          INT           DEFAULT NULL,
    total_amount     DECIMAL(10,2) NOT NULL,
    status           ENUM('pending','processing','shipped','delivered','cancelled') DEFAULT 'pending',
    shipping_address TEXT          DEFAULT NULL,
    created_at       TIMESTAMP     DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS order_items (
    id         INT AUTO_INCREMENT PRIMARY KEY,
    order_id   INT           DEFAULT NULL,
    product_id INT           DEFAULT NULL,
    quantity   INT           NOT NULL,
    price      DECIMAL(10,2) NOT NULL,
    FOREIGN KEY (order_id)   REFERENCES orders(id)   ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS cart (
    id         INT AUTO_INCREMENT PRIMARY KEY,
    user_id    INT          DEFAULT NULL,
    session_id VARCHAR(100) DEFAULT NULL,
    product_id INT          NOT NULL,
    quantity   INT          DEFAULT 1,
    FOREIGN KEY (user_id)    REFERENCES users(id)    ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS contacts (
    id         INT AUTO_INCREMENT PRIMARY KEY,
    name       VARCHAR(100) NOT NULL,
    email      VARCHAR(100) NOT NULL,
    phone      VARCHAR(20)  DEFAULT NULL,
    subject    VARCHAR(200) DEFAULT NULL,
    message    TEXT         NOT NULL,
    status     ENUM('new','read','replied') DEFAULT 'new',
    created_at TIMESTAMP    DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Categories seed
INSERT INTO categories (name, slug) VALUES
('Fiction',              'fiction'),
('Non-Fiction',          'non-fiction'),
('Science & Technology', 'science-technology'),
('History',              'history'),
('Self Help',            'self-help'),
('Children',             'children');

-- Products seed (add your images to uploads/ folder with matching filenames)
INSERT INTO products (category_id, title, author, description, price, original_price, image, stock, featured) VALUES
(1, 'The Great Gatsby',        'F. Scott Fitzgerald', 'A story of the fabulously wealthy Jay Gatsby.',                                299.00, 399.00, 'gatsby.jpg',      50, 1),
(1, 'To Kill a Mockingbird',   'Harper Lee',          'A novel of a childhood in a sleepy Southern town.',                            349.00, 450.00, 'mockingbird.jpg', 40, 1),
(1, '1984',                    'George Orwell',       'A dystopian cautionary tale about totalitarianism.',                           279.00, 350.00, '1984.jpg',        60, 1),
(2, 'Sapiens',                 'Yuval Noah Harari',   'A brief history of humankind.',                                                499.00, 599.00, 'sapiens.jpg',     35, 1),
(2, 'Atomic Habits',           'James Clear',         'An easy way to build good habits and break bad ones.',                         449.00, 550.00, 'atomic.jpg',      45, 1),
(3, 'A Brief History of Time', 'Stephen Hawking',     'A landmark volume in science writing.',                                        399.00, 499.00, 'hawking.jpg',     30, 1),
(4, 'Guns, Germs, and Steel',  'Jared Diamond',       'The fates of human societies.',                                                429.00, 529.00, 'guns.jpg',        25, 0),
(5, 'The Power of Now',        'Eckhart Tolle',       'A guide to spiritual enlightenment.',                                          329.00, 429.00, 'power.jpg',       55, 0),
(6, 'Charlotte''s Web',        'E.B. White',          'The classic story of Wilbur the pig and Charlotte the spider.',                199.00, 249.00, 'charlotte.jpg',   70, 0),
(3, 'The Pragmatic Programmer','David Thomas',        'Your journey to mastery in software development.',                             599.00, 699.00, 'pragmatic.jpg',   20, 0);

-- Default admin account
-- Username: admin | Password: admin123
INSERT INTO admins (username, password, email) VALUES
('admin', '$2b$12$P5doPJRpOPC9hsw4PHDlO.AtzoDWksd.dvQ46gAMSiZ/zBmiPyNoa', 'admin@bookstore.com')
ON DUPLICATE KEY UPDATE username = username;
