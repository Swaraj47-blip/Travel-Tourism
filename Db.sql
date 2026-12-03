CREATE DATABASE IF NOT EXISTS Temp_db;

USE Temp_db;

-- USERS

CREATE TABLE users (

id INT AUTO_INCREMENT PRIMARY KEY,

name VARCHAR(100),

email VARCHAR(100) UNIQUE,

password VARCHAR(255)

);

-- BOOKINGS

CREATE TABLE bookings (

id INT AUTO_INCREMENT PRIMARY KEY,

name VARCHAR(100),

email VARCHAR(100),

phone VARCHAR(20),

destination VARCHAR(100),

travel_date DATE,

persons INT

);

CREATE TABLE payments (

id INT AUTO_INCREMENT PRIMARY KEY,

booking_id INT,

payment_method VARCHAR(50),

card_name VARCHAR(100),

amount DECIMAL(10,2),

payment_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP

);

CREATE TABLE admins (

id INT AUTO_INCREMENT PRIMARY KEY,

username VARCHAR(100),

password VARCHAR(255)

);

INSERT INTO admins (username, password)
VALUES ('admin', 'admin123');