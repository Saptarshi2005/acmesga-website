<?php
/**
 * ACMESGA 2027 - Database Connection Wrapper
 * Supports SQLite 3 (default zero-config local & standalone deployment) and MySQL via environment configuration.
 */

require_once __DIR__ . '/../config/config.php';

function get_db_connection() {
    static $pdo = null;

    if ($pdo !== null) {
        return $pdo;
    }

    $driverPreference = strtolower(DB_DRIVER);

    // Try MySQL only when explicitly configured (mysql or auto with credentials)
    if ($driverPreference === 'mysql' || ($driverPreference === 'auto' && DB_USER !== '')) {
        try {
            $dsnServer = "mysql:host=" . DB_HOST . ";port=" . DB_PORT . ";charset=utf8mb4";
            $testPdo = new PDO($dsnServer, DB_USER, DB_PASS, [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_TIMEOUT => 2,
            ]);
            $testPdo->exec("CREATE DATABASE IF NOT EXISTS `" . DB_NAME . "` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");

            $dsn = "mysql:host=" . DB_HOST . ";port=" . DB_PORT . ";dbname=" . DB_NAME . ";charset=utf8mb4";
            $pdo = new PDO($dsn, DB_USER, DB_PASS, [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            ]);

            $tablesStmt = $pdo->query("SHOW TABLES LIKE 'submissions'");
            if ($tablesStmt->rowCount() === 0) {
                seed_database($pdo, 'mysql');
            }
            return $pdo;
        } catch (Exception $e) {
            if ($driverPreference === 'mysql') {
                error_log('ACMESGA MySQL connection error: ' . $e->getMessage());
                http_response_code(500);
                die('Database service unavailable. Please contact the conference administrator.');
            }
        }
    }

    // Primary / Fallback SQLite 3
    try {
        $sqliteDir = dirname(SQLITE_PATH);
        if (!is_dir($sqliteDir)) {
            mkdir($sqliteDir, 0755, true);
        }
        $isNew = !file_exists(SQLITE_PATH) || filesize(SQLITE_PATH) === 0;

        $pdo = new PDO('sqlite:' . SQLITE_PATH, null, null, [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        ]);

        if ($isNew) {
            seed_database($pdo, 'sqlite');
        }
        return $pdo;
    } catch (Exception $sqliteErr) {
        error_log('ACMESGA SQLite connection error: ' . $sqliteErr->getMessage());
        http_response_code(500);
        die('Database service unavailable. Please verify directory write permissions.');
    }
}

function seed_database(PDO $pdo, $type = 'sqlite') {
    if ($type === 'mysql') {
        $schemaFile = __DIR__ . '/../database/schema.sql';
        if (file_exists($schemaFile)) {
            $sql = file_get_contents($schemaFile);
            $pdo->exec($sql);
        }
        return;
    }

    $sqliteSql = "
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
        payment_mode TEXT DEFAULT 'Awaiting Confirmation',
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
    ";
    $pdo->exec($sqliteSql);

    // Seed admin user from env var hash if configured; in local dev fallback to standard setup hash
    $adminUser = env_val('ACMESGA_ADMIN_USER', 'admin');
    $adminHash = env_val('ACMESGA_ADMIN_PASS_HASH', '');
    if ($adminHash === '' && ACMESGA_ENV === 'development') {
        $adminHash = password_hash('acmesga-dev-admin', PASSWORD_DEFAULT);
    }
    if ($adminHash !== '') {
        $stmt = $pdo->prepare('INSERT OR IGNORE INTO users (username, password, full_name, role) VALUES (?, ?, ?, ?)');
        $stmt->execute([$adminUser, $adminHash, 'Conference Administrator', 'admin']);
    }

    $seedAnn = [
        ['Call for Papers Active', 'Open', 'primary', 'Submit original full manuscripts via Microsoft CMT (Track ID: ACMESGA2027) by 31 January 2027.'],
        ['Publication Channel', 'Atlantis Press', 'info', 'Accepted and presented papers will be submitted for consideration by Atlantis Press, part of Springer Nature (Advances in Engineering Research).'],
        ['Hybrid Mode Confirmed', '23–24 Apr 2027', 'success', 'Held in hybrid mode (physical & virtual) at JIS College of Engineering, Kalyani, India.']
    ];
    $count = (int)$pdo->query('SELECT COUNT(*) FROM announcements')->fetchColumn();
    if ($count === 0) {
        $ins = $pdo->prepare('INSERT INTO announcements (title, badge, type, content, is_active) VALUES (?, ?, ?, ?, 1)');
        foreach ($seedAnn as $row) {
            $ins->execute($row);
        }
    }
}
