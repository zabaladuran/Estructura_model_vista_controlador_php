-- SQL script to create the database and necessary tables for the application

CREATE DATABASE mi_web_db;

USE mi_web_db;

-- Table for storing messages
CREATE TABLE messages (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL,
    content TEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);