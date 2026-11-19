-- ACMESGA 2K27 - Database Schema
-- Compatible with MySQL (XAMPP MariaDB) and SQLite 3

CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    full_name VARCHAR(100) NOT NULL,
    role VARCHAR(20) DEFAULT 'admin',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS submissions (
    id INT AUTO_INCREMENT PRIMARY KEY,
    submission_code VARCHAR(30) NOT NULL UNIQUE,
    title VARCHAR(255) NOT NULL,
    track_id VARCHAR(20) NOT NULL,
    track_name VARCHAR(150) NOT NULL,
    primary_author VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL,
    affiliation VARCHAR(200) NOT NULL,
    country VARCHAR(80) DEFAULT 'India',
    coauthors TEXT,
    abstract TEXT NOT NULL,
    keywords VARCHAR(255),
    file_path VARCHAR(255),
    file_name VARCHAR(255),
    file_size INT DEFAULT 0,
    status VARCHAR(50) DEFAULT 'Under Review',
    reviewer_comments TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS registrations (
    id INT AUTO_INCREMENT PRIMARY KEY,
    reg_code VARCHAR(30) NOT NULL UNIQUE,
    submission_code VARCHAR(30),
    category VARCHAR(100) NOT NULL,
    delegate_name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL,
    phone VARCHAR(30),
    affiliation VARCHAR(200) NOT NULL,
    country VARCHAR(80) DEFAULT 'India',
    amount DECIMAL(10,2) NOT NULL,
    currency VARCHAR(10) DEFAULT 'INR',
    payment_mode VARCHAR(50) DEFAULT 'NEFT/RTGS',
    transaction_utr VARCHAR(100) NOT NULL,
    receipt_path VARCHAR(255),
    status VARCHAR(50) DEFAULT 'Pending Verification',
    notes TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS inquiries (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL,
    subject VARCHAR(150) NOT NULL,
    message TEXT NOT NULL,
    status VARCHAR(30) DEFAULT 'Unread',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS announcements (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    badge VARCHAR(50) NOT NULL,
    type VARCHAR(30) DEFAULT 'primary',
    content TEXT NOT NULL,
    is_active TINYINT DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Seed Initial Administrator (Username: admin, Password: password123)
-- bcrypt hash for password123: $2y$10$wT3bT8m2C71J8b5r0wZ0ge6WfT5yU6kH8o8qP4x3a1B9e0r9G9mGi
INSERT INTO users (username, password, full_name, role)
SELECT 'admin', '$2y$10$wT3bT8m2C71J8b5r0wZ0ge6WfT5yU6kH8o8qP4x3a1B9e0r9G9mGi', 'Conference Administrator', 'admin'
WHERE NOT EXISTS (SELECT 1 FROM users WHERE username = 'admin');

-- Seed Initial Announcements
INSERT INTO announcements (title, badge, type, content, is_active)
SELECT 'Call for Papers Active', 'Active', 'primary', 'Prospective authors are invited to submit manuscripts across all 5 tracks by January 31, 2027.', 1
WHERE NOT EXISTS (SELECT 1 FROM announcements WHERE id = 1);

INSERT INTO announcements (title, badge, type, content, is_active)
SELECT 'Publisher & Indexing Channel', 'Official', 'info', 'Accepted and presented papers will be submitted to proceedings and book series indexed in Scopus and Web of Science (CRC Press / Taylor & Francis).', 1
WHERE NOT EXISTS (SELECT 1 FROM announcements WHERE id = 2);

INSERT INTO announcements (title, badge, type, content, is_active)
SELECT 'Hybrid Presentations Supported', 'Confirmed', 'success', 'Both physical oral sessions in Kalyani and interactive online presentation modes will be available for overseas authors.', 1
WHERE NOT EXISTS (SELECT 1 FROM announcements WHERE id = 3);
