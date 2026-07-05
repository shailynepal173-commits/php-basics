CREATE DATABASE shop_system;

USE shop_system;

CREATE TABLE categories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    rank_no INT NOT NULL,
    status ENUM('publish','unpublish') NOT NULL DEFAULT 'unpublish'
}

CREATE TABLE products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    category_id INT NOT NULL,
    name VARCHAR(150) NOT NULL,
    price DECIMAL(10,2) NOT NULL,
    status ENUM('publish','unpublish') NOT NULL DEFAULT 'unpublish',
    description VARCHAR(500) NOT NULL,
    image VARCHAR(255) NOT NULL
);

INSERT INTO categories (name, rank_no, status)
VALUES ('Electronics', 1, 'publish');
INSERT INTO products (category_id, name, price, status, description, image)
VALUES (1, 'iPhone 15', 999.99, 'publish', 'Latest Apple', 'iphone15.jpg');

USE shop_system;
SHOW TABLES;
SELECT * FROM categories;
SELECT * FROM products;