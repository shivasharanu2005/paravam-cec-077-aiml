-- Create database
CREATE DATABASE IF NOT EXISTS online_voting;
USE online_voting;

-- Create users table
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    voted TINYINT(1) DEFAULT 0
);

-- Create candidates table
CREATE TABLE IF NOT EXISTS candidates (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(50) NOT NULL,
    votes INT DEFAULT 0
);

-- Insert candidates
INSERT INTO candidates (name) VALUES
('Candidate A'),
('Candidate B'),
('Candidate C');

-- Insert users (plaintext passwords for testing only)
INSERT INTO users (username, password) VALUES
('admin', 'admin123'),
('user1', '1234');
