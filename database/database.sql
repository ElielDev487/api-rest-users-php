CREATE DATABASE IF NOT EXISTS api_test;

USE api_test;

CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

INSERT INTO users (nom, email) VALUES 
('Kouassi Jean', 'jean@mail.com'),
('Aïcha Sow', 'aicha@mail.com');