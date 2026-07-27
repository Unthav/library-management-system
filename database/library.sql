-- Library Management System database schema
-- Import with: mysql -u root -p < database/library.sql

CREATE DATABASE IF NOT EXISTS library_db;
USE library_db;

CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    fullname VARCHAR(100) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    username VARCHAR(50) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS books (
    id INT AUTO_INCREMENT PRIMARY KEY,
    isbn VARCHAR(50) UNIQUE NOT NULL,
    book_name VARCHAR(200) NOT NULL,
    author_name VARCHAR(100) NOT NULL,
    publish_year YEAR,
    quantity INT NOT NULL DEFAULT 1,
    available INT NOT NULL DEFAULT 1
);

-- NOTE: borrow_records references books by ISBN (not book_id) because
-- that's what the application code actually queries against.
CREATE TABLE IF NOT EXISTS borrow_records (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    isbn VARCHAR(50) NOT NULL,
    borrow_date DATETIME,
    return_date DATETIME NULL,
    status ENUM('Borrowed','Returned') DEFAULT 'Borrowed',
    FOREIGN KEY (user_id) REFERENCES users(id),
    FOREIGN KEY (isbn) REFERENCES books(isbn)
);

CREATE TABLE IF NOT EXISTS feedback (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_name VARCHAR(100) NOT NULL,
    message TEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS admin (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL
);

-- Default admin account: username "admin", password "admin123"
-- CHANGE THIS PASSWORD IMMEDIATELY AFTER FIRST LOGIN.
-- Hash generated with PHP's password_hash(..., PASSWORD_DEFAULT).
INSERT INTO admin (username, password)
VALUES ('admin', '$2y$10$em3zg..6Beiog0GjaCm/O.cYht1b.3gEoHlSsLQ/PH5Sl40n2OU3K')
ON DUPLICATE KEY UPDATE username = username;
