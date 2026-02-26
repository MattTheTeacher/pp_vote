-- PP Vote - Database Setup
-- Lesson 11 includes users table for simple auth

CREATE DATABASE IF NOT EXISTS pp_vote;
USE pp_vote;

DROP TABLE IF EXISTS proposals;
CREATE TABLE proposals (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    description TEXT NOT NULL,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
);

DROP TABLE IF EXISTS users;
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(190) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
);

-- Seed proposals (optional)
INSERT INTO proposals (title, description) VALUES
('Improve student Wi‑Fi', 'Upgrade access points across campus.'),
('Add more computers', 'Increase lab machines for peak sessions.');
