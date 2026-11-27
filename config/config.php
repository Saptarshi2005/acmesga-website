<?php
/**
 * ACMESGA 2K27 - Master Configuration File
 * Designed for plug-and-play execution in XAMPP / Apache / Nginx
 */

// Start session securely if not already active and not in CLI mode
if (php_sapi_name() !== 'cli' && session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Conference Identity
define('CONF_NAME', 'International Conference on Advances in Communication, Medical Electronics & Smart Grid Automation');
define('CONF_SHORT_NAME', 'ACMESGA 2K27');
define('CONF_EDITION', '3rd Edition (2027)');
define('CONF_WORKING_NICKNAME', 'ACMEmega 2K27');
define('CONF_DATES', 'April 23 – 24, 2027');
define('CONF_VENUE', 'JIS College of Engineering Campus, Kalyani, Nadia, West Bengal, India');
define('CONF_INSTITUTION', 'JIS College of Engineering (Autonomous)');
define('CONF_ACCREDITATION', 'NAAC \'A\' Accredited | Autonomous Institution | NIRF Innovation Ranked');
define('CONF_EMAIL', 'acmesga@jiscollege.ac.in');
define('CONF_PHONE', '+91 33 2582 2865');
define('CONF_MODE', 'Hybrid Mode (In-Person at Kalyani & Virtual)');
define('CONF_PUBLISHER', 'Atlantis Press, part of Springer Nature');
define('CONF_SERIES', 'Advances in Engineering Research');
define('CONF_OFFICIAL_URL', 'https://www.jiscollege.ac.in/ACMESGA-2027/');

// Database Configuration (Default XAMPP credentials)
define('DB_HOST', 'localhost');
define('DB_PORT', 3306);
define('DB_NAME', 'acmesga_2027');
define('DB_USER', 'root');
define('DB_PASS', '');

// SQLite Fallback Path (Zero-config execution even if MySQL is offline)
define('SQLITE_PATH', __DIR__ . '/../database/acmesga.sqlite');

// Automatic Dynamic Base URL Detection
$is_https = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') || (isset($_SERVER['SERVER_PORT']) && $_SERVER['SERVER_PORT'] == 443);
$protocol = $is_https ? "https://" : "http://";
$host = $_SERVER['HTTP_HOST'] ?? 'localhost';

if (php_sapi_name() === 'cli') {
    $base_dir = '/ACMESGA';
} else {
    $script_name = $_SERVER['SCRIPT_NAME'] ?? '';
    $dir_path = dirname($script_name);
    if (basename($dir_path) === 'admin' || basename($dir_path) === 'api') {
        $base_dir = dirname($dir_path);
    } else {
        $base_dir = $dir_path;
    }
}
$base_dir = rtrim($base_dir, '/\\');
define('BASE_PATH', $base_dir);
define('BASE_URL', $protocol . $host . ($base_dir ? $base_dir : '') . '/');

// Helper Functions
function base_url($path = '') {
    $clean_path = ltrim($path, '/');
    return rtrim(BASE_URL, '/') . '/' . $clean_path;
}

function asset_url($path = '') {
    return base_url('assets/' . ltrim($path, '/'));
}

function sanitize($data) {
    if (is_array($data)) {
        return array_map('sanitize', $data);
    }
    return htmlspecialchars(trim((string)$data), ENT_QUOTES, 'UTF-8');
}

function set_flash($type, $message) {
    $_SESSION['flash'] = ['type' => $type, 'message' => $message];
}

function get_flash() {
    if (isset($_SESSION['flash'])) {
        $flash = $_SESSION['flash'];
        unset($_SESSION['flash']);
        return $flash;
    }
    return null;
}

function is_admin_logged_in() {
    return isset($_SESSION['admin_user_id']) && !empty($_SESSION['admin_user_id']);
}
