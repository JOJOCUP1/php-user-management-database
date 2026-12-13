-- Run this once to set up the database before starting the app

CREATE DATABASE IF NOT EXISTS user_management;
USE user_management;

CREATE TABLE IF NOT EXISTS users (
    id         INT AUTO_INCREMENT PRIMARY KEY,
    name       VARCHAR(100)                       NOT NULL,
    email      VARCHAR(150)                       NOT NULL UNIQUE,
    password   VARCHAR(255)                       NOT NULL,
    role       ENUM('Admin', 'Regular User')      NOT NULL DEFAULT 'Regular User',
    created_at TIMESTAMP                          DEFAULT CURRENT_TIMESTAMP
);

-- Seed an admin account (password: REDACTED
INSERT INTO users (name, email, password, role) VALUES
(
    'Alice',
    'alice@example.com',
    'REDACTED', -- admin123
    'Admin'
);

-- Seed a regular user (password: REDACTED
INSERT INTO users (name, email, password, role) VALUES
(
    'Bob',
    'bob@example.com',
    'REDACTED', -- user123
    'Regular User'
);
