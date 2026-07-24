CREATE DATABASE IF NOT EXISTS minishop_cse485
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE minishop_cse485;

CREATE TABLE IF NOT EXISTS categories (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL UNIQUE,
    description TEXT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

INSERT INTO categories (name, description)
VALUES
    ('Bàn phím', 'Danh mục bàn phím MiniShop'),
    ('Chuột', 'Danh mục chuột MiniShop'),
    ('Màn hình', 'Danh mục màn hình MiniShop')
ON DUPLICATE KEY UPDATE
    description = VALUES(description);
