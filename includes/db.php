<?php
/**
 * ACMESGA 2K27 - Intelligent Database Connection Wrapper
 * Auto-detects MySQL (XAMPP default) with automatic SQLite 3 fallback.
 */

require_once __DIR__ . '/../config/config.php';

function get_db_connection() {
    static $pdo = null;

    if ($pdo !== null) {
        return $pdo;
    }

    $driver = 'mysql';

    // 1. Try MySQL Connection
    try {
        // Connect to server first to verify/create database
        $dsn_server = "mysql:host=" . DB_HOST . ";port=" . DB_PORT . ";charset=utf8mb4";
        $test_pdo = new PDO($dsn_server, DB_USER, DB_PASS, [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_TIMEOUT => 2
        ]);

        // Auto-create database if missing
        $test_pdo->exec("CREATE DATABASE IF NOT EXISTS `" . DB_NAME . "` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");

        // Connect to target database
        $dsn = "mysql:host=" . DB_HOST . ";port=" . DB_PORT . ";dbname=" . DB_NAME . ";charset=utf8mb4";
        $pdo = new PDO($dsn, DB_USER, DB_PASS, [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
        ]);

        // Verify if tables exist, otherwise auto-seed
        $tables_stmt = $pdo->query("SHOW TABLES LIKE 'submissions'");
        if ($tables_stmt->rowCount() === 0) {
            seed_database($pdo, 'mysql');
        }

        return $pdo;

    } catch (Exception $e) {
        // MySQL connection failed, fallback to SQLite
        $driver = 'sqlite';
    }

    // 2. Fallback to SQLite
    try {
        $sqlite_file = SQLITE_PATH;
        $is_new = !file_exists($sqlite_file);

        $pdo = new PDO("sqlite:" . $sqlite_file, null, null, [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
        ]);

        if ($is_new || filesize($sqlite_file) === 0) {
            seed_database($pdo, 'sqlite');
        }

        return $pdo;
    } catch (Exception $sqlite_err) {
        die("Database Connection Error: Could not connect to MySQL or SQLite. Details: " . htmlspecialchars($sqlite_err->getMessage()));
    }
}

function seed_database(PDO $pdo, $type = 'mysql') {
    if ($type === 'mysql') {
        $schema_file = __DIR__ . '/../database/schema.sql';
        if (file_exists($schema_file)) {
            $sql = file_get_contents($schema_file);
            $pdo->exec($sql);
        }
    } else {
        // SQLite Compatible Schema
        $sqlite_sql = "
        CREATE TABLE IF NOT EXISTS users (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            username TEXT NOT NULL UNIQUE,
            password TEXT NOT NULL,
            full_name TEXT NOT NULL,
            role TEXT DEFAULT 'admin',
            created_at DATETIME DEFAULT CURRENT_TIMESTAMP
        );

        CREATE TABLE IF NOT EXISTS submissions (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            submission_code TEXT NOT NULL UNIQUE,
            title TEXT NOT NULL,
            track_id TEXT NOT NULL,
            track_name TEXT NOT NULL,
            primary_author TEXT NOT NULL,
            email TEXT NOT NULL,
            affiliation TEXT NOT NULL,
            country TEXT DEFAULT 'India',
            coauthors TEXT,
            abstract TEXT NOT NULL,
            keywords TEXT,
            file_path TEXT,
            file_name TEXT,
            file_size INTEGER DEFAULT 0,
            status TEXT DEFAULT 'Under Review',
            reviewer_comments TEXT,
            created_at DATETIME DEFAULT CURRENT_TIMESTAMP
        );

        CREATE TABLE IF NOT EXISTS registrations (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            reg_code TEXT NOT NULL UNIQUE,
            submission_code TEXT,
            category TEXT NOT NULL,
            delegate_name TEXT NOT NULL,
            email TEXT NOT NULL,
            phone TEXT,
            affiliation TEXT NOT NULL,
            country TEXT DEFAULT 'India',
            amount REAL NOT NULL,
            currency TEXT DEFAULT 'INR',
            payment_mode TEXT DEFAULT 'NEFT/RTGS',
            transaction_utr TEXT NOT NULL,
            receipt_path TEXT,
            status TEXT DEFAULT 'Pending Verification',
            notes TEXT,
            created_at DATETIME DEFAULT CURRENT_TIMESTAMP
        );

        CREATE TABLE IF NOT EXISTS inquiries (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            name TEXT NOT NULL,
            email TEXT NOT NULL,
            subject TEXT NOT NULL,
            message TEXT NOT NULL,
            status TEXT DEFAULT 'Unread',
            created_at DATETIME DEFAULT CURRENT_TIMESTAMP
        );

        CREATE TABLE IF NOT EXISTS announcements (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            title TEXT NOT NULL,
            badge TEXT NOT NULL,
            type TEXT DEFAULT 'primary',
            content TEXT NOT NULL,
            is_active INTEGER DEFAULT 1,
            created_at DATETIME DEFAULT CURRENT_TIMESTAMP
        );

        INSERT OR IGNORE INTO users (id, username, password, full_name, role)
        VALUES (1, 'admin', '$2y$10\$wT3bT8m2C71J8b5r0wZ0ge6WfT5yU6kH8o8qP4x3a1B9e0r9G9mGi', 'Conference Administrator', 'admin');

        INSERT OR IGNORE INTO announcements (id, title, badge, type, content, is_active)
        VALUES (1, 'Call for Papers Active', 'Active', 'primary', 'Prospective authors are invited to submit manuscripts across all 5 tracks by January 31, 2027.', 1);

        INSERT OR IGNORE INTO announcements (id, title, badge, type, content, is_active)
        VALUES (2, 'Publisher & Indexing Channel', 'Official', 'info', 'Accepted papers submitted to Scopus and Web of Science indexed proceedings (CRC Press / Taylor & Francis).', 1);

        INSERT OR IGNORE INTO announcements (id, title, badge, type, content, is_active)
        VALUES (3, 'Hybrid Presentations Supported', 'Confirmed', 'success', 'Both physical sessions in Kalyani and interactive online presentation modes are available for overseas authors.', 1);
        ";
        $pdo->exec($sqlite_sql);
    }
}
