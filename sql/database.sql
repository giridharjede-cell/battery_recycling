-- Create database
CREATE DATABASE IF NOT EXISTS battery_recycling_db;
USE battery_recycling_db;

-- Users table
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) UNIQUE NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    full_name VARCHAR(100),
    phone VARCHAR(20),
    address TEXT,
    user_type ENUM('user', 'admin') DEFAULT 'user',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Recycling centers table
CREATE TABLE recycling_centers (
    id INT AUTO_INCREMENT PRIMARY KEY,
    center_name VARCHAR(100) NOT NULL,
    location VARCHAR(255) NOT NULL,
    city VARCHAR(50),
    state VARCHAR(50),
    pincode VARCHAR(10),
    phone VARCHAR(20),
    email VARCHAR(100),
    capacity INT DEFAULT 0,
    current_stock INT DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Areas/Coverage table
CREATE TABLE coverage_areas (
    id INT AUTO_INCREMENT PRIMARY KEY,
    area_name VARCHAR(100) NOT NULL,
    city VARCHAR(50),
    pincode VARCHAR(10),
    center_id INT,
    pickup_available BOOLEAN DEFAULT FALSE,
    FOREIGN KEY (center_id) REFERENCES recycling_centers(id) ON DELETE SET NULL
);

-- Waste/Battery records table
CREATE TABLE battery_waste (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT,
    battery_type ENUM('lithium', 'lead_acid', 'alkaline', 'ni_cd', 'other') NOT NULL,
    weight_kg DECIMAL(10,2) NOT NULL,
    quantity INT DEFAULT 1,
    pickup_location TEXT,
    scheduled_date DATE,
    status ENUM('pending', 'scheduled', 'collected', 'recycled', 'cancelled') DEFAULT 'pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- Recycling requests table
CREATE TABLE recycling_requests (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT,
    center_id INT,
    battery_type VARCHAR(50),
    weight_kg DECIMAL(10,2),
    request_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    status ENUM('pending', 'approved', 'completed', 'rejected') DEFAULT 'pending',
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (center_id) REFERENCES recycling_centers(id) ON DELETE SET NULL
);

-- Insert sample data
INSERT INTO users (username, email, password, full_name, user_type) VALUES 
('admin', 'admin@recycling.com', MD5('admin123'), 'System Admin', 'admin');

INSERT INTO recycling_centers (center_name, location, city, state, pincode, phone, capacity) VALUES 
('Green Battery Hub', 'Industrial Area Phase 1', 'Delhi', 'Delhi', '110001', '9876543210', 5000),
('EcoBatt Solutions', 'Sector 62', 'Noida', 'UP', '201301', '9876543211', 3000),
('PowerCycle Center', 'Electronic City', 'Bangalore', 'Karnataka', '560100', '9876543212', 4000);

INSERT INTO coverage_areas (area_name, city, pincode, center_id, pickup_available) VALUES 
('Connaught Place', 'Delhi', '110001', 1, TRUE),
('Saket', 'Delhi', '110017', 1, TRUE),
('Sector 62', 'Noida', '201301', 2, TRUE),
('Indiranagar', 'Bangalore', '560038', 3, TRUE);

-- Insert sample waste records
INSERT INTO battery_waste (user_id, battery_type, weight_kg, quantity, status) VALUES 
(1, 'lithium', 5.50, 3, 'pending');