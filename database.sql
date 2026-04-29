-- Database Schema for Car Rental System
CREATE DATABASE IF NOT EXISTS rental_mobil;
USE rental_mobil;

-- Users table
CREATE TABLE users (
    id INT(11) PRIMARY KEY AUTO_INCREMENT,
    username VARCHAR(50) UNIQUE NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    full_name VARCHAR(100) NOT NULL,
    phone VARCHAR(20),
    address TEXT,
    role ENUM('user', 'admin') DEFAULT 'user',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Cars table
CREATE TABLE cars (
    id INT(11) PRIMARY KEY AUTO_INCREMENT,
    brand VARCHAR(50) NOT NULL,
    model VARCHAR(50) NOT NULL,
    year INT(4) NOT NULL,
    license_plate VARCHAR(20) UNIQUE NOT NULL,
    daily_rate DECIMAL(10,2) NOT NULL,
    image VARCHAR(255),
    description TEXT,
    status ENUM('available', 'rented', 'maintenance') DEFAULT 'available',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Bookings table
CREATE TABLE bookings (
    id INT(11) PRIMARY KEY AUTO_INCREMENT,
    user_id INT(11) NOT NULL,
    car_id INT(11) NOT NULL,
    start_date DATE NOT NULL,
    end_date DATE NOT NULL,
    total_amount DECIMAL(10,2) NOT NULL,
    status ENUM('pending', 'confirmed', 'cancelled', 'completed') DEFAULT 'pending',
    booking_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id),
    FOREIGN KEY (car_id) REFERENCES cars(id)
);

-- Payments table
CREATE TABLE payments (
    id INT(11) PRIMARY KEY AUTO_INCREMENT,
    booking_id INT(11) NOT NULL,
    amount DECIMAL(10,2) NOT NULL,
    payment_method VARCHAR(50) NOT NULL,
    payment_status ENUM('pending', 'completed', 'failed') DEFAULT 'pending',
    payment_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (booking_id) REFERENCES bookings(id)
);

-- Insert sample admin user
INSERT INTO users (username, email, password, full_name, role) VALUES 
('admin', 'admin@rental.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Administrator', 'admin');

-- Insert sample cars
INSERT INTO cars (brand, model, year, license_plate, daily_rate, description, status) VALUES 
('Toyota', 'Avanza', 2022, 'B 1234 ABC', 350000, 'Mobil keluarga yang nyaman dan irit bahan bakar', 'available'),
('Honda', 'Jazz', 2023, 'B 5678 DEF', 400000, 'Mobil hatchback sporty untuk perkotaan', 'available'),
('Suzuki', 'Ertiga', 2022, 'B 9012 GHI', 450000, 'Mobil MPV yang luas dan multifungsi', 'available'),
('Daihatsu', 'Xenia', 2021, 'B 3456 JKL', 300000, 'Mobil MPV ekonomis dengan kapasitas 7 penumpang', 'available'),
('Mitsubishi', 'Pajero', 2023, 'B 7890 MNO', 800000, 'SUV premium untuk petualangan Anda', 'available');
