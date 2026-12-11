<?php
/**
 * ACMESGA 2027 - Master Configuration & Security Helpers
 * Environment-driven, portable across local PHP built-in server and Apache/Nginx subdirectories (/ACMESGA/ or /ACMESGA-2027/).
 */

date_default_timezone_set('Asia/Kolkata');

// Lightweight .env loader (never exposes credentials to public web root)
$envFile = __DIR__ . '/../.env';
if (is_file($envFile) && is_readable($envFile)) {
    $lines = file($envFile, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    foreach ($lines as $line) {
        $trimmed = trim($line);
        if ($trimmed === '' || strpos($trimmed, '#') === 0 || strpos($trimmed, '=') === false) {
            continue;
        }
        [$k, $v] = explode('=', $trimmed, 2);
        $k = trim($k);
        $v = trim($v, " \t\n\r\0\x0B\"'");
        if ($k !== '' && getenv($k) === false) {
            putenv("$k=$v");
            $_ENV[$k] = $v;
        }
    }
}

function env_val($key, $default = '') {
    $val = getenv($key);
    return ($val !== false && $val !== '') ? $val : $default;
}

define('ACMESGA_ENV', env_val('ACMESGA_ENV', 'production'));

// Safe production error handling
if (ACMESGA_ENV === 'development') {
    ini_set('display_errors', '0');
    error_reporting(E_ALL);
} else {
    ini_set('display_errors', '0');
    error_reporting(E_ALL & ~E_NOTICE & ~E_DEPRECATED);
}

// Start hardened PHP session if not in CLI mode
if (php_sapi_name() !== 'cli' && session_status() === PHP_SESSION_NONE) {
    $isHttps = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
        || (isset($_SERVER['SERVER_PORT']) && (int)$_SERVER['SERVER_PORT'] === 443);

    session_set_cookie_params([
        'lifetime' => 0,
        'path' => '/',
        'httponly' => true,
        'secure' => $isHttps,
        'samesite' => 'Lax',
    ]);
    session_start();
}

// Emit HTTP security headers when headers have not yet been sent
if (php_sapi_name() !== 'cli' && !headers_sent()) {
    header('X-Content-Type-Options: nosniff');
    header('X-Frame-Options: SAMEORIGIN');
    header('Referrer-Policy: strict-origin-when-cross-origin');
    header('Permissions-Policy: geolocation=(), microphone=(), camera=()');
}

/**
 * Load single-source-of-truth conference JSON configuration
 */
function get_conference_data() {
    static $data = null;
    if ($data === null) {
        $jsonPath = __DIR__ . '/conference.json';
        if (is_file($jsonPath)) {
            $decoded = json_decode(file_get_contents($jsonPath), true);
            $data = is_array($decoded) ? $decoded : [];
        } else {
            $data = [];
        }
    }
    return $data;
}

$_conf = get_conference_data();
$_meta = $_conf['meta'] ?? [];

// Conference Identity Constants (loaded from centralized conference.json)
define('CONF_ACRONYM', $_meta['acronym'] ?? 'ACMESGA 2027');
define('CONF_NAME', $_meta['officialName'] ?? '3rd International Conference on Advances in Communication, Medical Electronics and Smart Grid Automation');
define('CONF_SHORT_NAME', $_meta['shortName'] ?? 'ACMESGA 2027');
define('CONF_DATES', $_meta['dates'] ?? '23–24 April 2027');
define('CONF_VENUE', $_meta['venueFull'] ?? 'JIS College of Engineering, Kalyani, Nadia, West Bengal, India');
define('CONF_VENUE_ADDRESS', $_meta['venueAddress'] ?? 'Block A, Phase III, Kalyani, Nadia, West Bengal, PIN - 741235, India');
define('CONF_INSTITUTION', $_meta['institution'] ?? 'JIS College of Engineering (Autonomous)');
define('CONF_ACCREDITATION', $_meta['accreditation'] ?? 'NAAC \'A\' Accredited | NBA Accredited | Autonomous Institution | NIRF Innovation Ranked');
define('CONF_EMAIL', $_meta['email'] ?? 'acmesga@jiscollege.ac.in');
define('CONF_PHONE', $_meta['phone'] ?? '+91 33 2582 2865');
define('CONF_MODE', $_meta['mode'] ?? 'Hybrid — Physical and Virtual');
define('CONF_PUBLISHER', $_meta['publisher'] ?? 'Atlantis Press, part of Springer Nature');
define('CONF_SERIES', $_meta['proceedingsSeries'] ?? 'Advances in Engineering Research');
define('CONF_OFFICIAL_URL', $_meta['officialWebsiteUrl'] ?? 'https://www.jiscollege.ac.in/ACMESGA-2027/');
define('CONF_CMT_URL', $_meta['cmtSubmissionUrl'] ?? 'https://cmt3.research.microsoft.com/User/Login?ReturnUrl=%2FACMESGA2027%2FSubmission%2FIndex');
define('CONF_CANONICAL_BASE', env_val('ACMESGA_CANONICAL_BASE', ''));

// Database Configuration (environment-driven; SQLite default requires zero external server)
define('DB_DRIVER', env_val('ACMESGA_DB_DRIVER', 'sqlite'));
define('DB_HOST', env_val('ACMESGA_DB_HOST', '127.0.0.1'));
define('DB_PORT', (int)env_val('ACMESGA_DB_PORT', '3306'));
define('DB_NAME', env_val('ACMESGA_DB_NAME', 'acmesga_2027'));
define('DB_USER', env_val('ACMESGA_DB_USER', ''));
define('DB_PASS', env_val('ACMESGA_DB_PASS', ''));
define('SQLITE_PATH', __DIR__ . '/../database/acmesga.sqlite');

// Configurable Dynamic Base Path (works at /, /ACMESGA/, or /ACMESGA-2027/)
$is_https = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
    || (isset($_SERVER['SERVER_PORT']) && (int)$_SERVER['SERVER_PORT'] === 443);
$protocol = $is_https ? 'https://' : 'http://';
$host = $_SERVER['HTTP_HOST'] ?? 'localhost';

$configuredBase = env_val('ACMESGA_BASE_PATH', '');
if ($configuredBase !== '') {
    $base_dir = '/' . trim($configuredBase, '/\\');
} elseif (php_sapi_name() === 'cli') {
    $base_dir = '';
} else {
    $reqPath = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
    if ($reqPath === '/ACMESGA-2027' || strpos($reqPath, '/ACMESGA-2027/') === 0) {
        $base_dir = '/ACMESGA-2027';
    } elseif ($reqPath === '/ACMESGA' || strpos($reqPath, '/ACMESGA/') === 0) {
        $base_dir = '/ACMESGA';
    } else {
        $script_name = $_SERVER['SCRIPT_NAME'] ?? '';
        $dir_path = dirname($script_name);
        if (basename($dir_path) === 'admin' || basename($dir_path) === 'api') {
            $base_dir = dirname($dir_path);
        } else {
            $base_dir = $dir_path;
        }
        $base_dir = ($base_dir === '/' || $base_dir === '\\' || $base_dir === '.') ? '' : rtrim($base_dir, '/\\');
    }
}

define('BASE_PATH', $base_dir);
define('BASE_URL', $protocol . $host . ($base_dir ? $base_dir : '') . '/');

function base_url($path = '') {
    $clean_path = ltrim($path, '/');
    return rtrim(BASE_URL, '/') . '/' . $clean_path;
}

function asset_url($path = '') {
    return base_url('assets/' . ltrim($path, '/'));
}

function e($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

function sanitize($data) {
    if (is_array($data)) {
        return array_map('sanitize', $data);
    }
    return htmlspecialchars(trim((string)$data), ENT_QUOTES, 'UTF-8');
}

function sanitize_plain($value, $maxLen = 2000) {
    $clean = trim((string)$value);
    $clean = preg_replace('/[\x00-\x08\x0B\x0C\x0E-\x1F\x7F]/u', '', $clean);
    if ($maxLen > 0 && mb_strlen($clean, 'UTF-8') > $maxLen) {
        $clean = mb_substr($clean, 0, $maxLen, 'UTF-8');
    }
    return $clean;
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

// CSRF Protection
function csrf_token() {
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function csrf_field() {
    return '<input type="hidden" name="csrf_token" value="' . e(csrf_token()) . '">';
}

function verify_csrf($token = null) {
    $submitted = $token ?? ($_POST['csrf_token'] ?? '');
    if (!is_string($submitted) || $submitted === '' || empty($_SESSION['csrf_token'])) {
        return false;
    }
    return hash_equals($_SESSION['csrf_token'], $submitted);
}

// Lightweight session-based rate limiting for form endpoints
function check_rate_limit($actionKey, $maxAttempts = 5, $windowSeconds = 300) {
    $now = time();
    if (!isset($_SESSION['rate_limits'][$actionKey])) {
        $_SESSION['rate_limits'][$actionKey] = [];
    }
    $_SESSION['rate_limits'][$actionKey] = array_values(array_filter(
        $_SESSION['rate_limits'][$actionKey],
        fn($ts) => ($now - $ts) < $windowSeconds
    ));
    if (count($_SESSION['rate_limits'][$actionKey]) >= $maxAttempts) {
        return false;
    }
    $_SESSION['rate_limits'][$actionKey][] = $now;
    return true;
}

// Guard against CSV formula injection during admin CSV exports
function csv_safe_cell($value) {
    $str = (string)$value;
    if ($str !== '' && preg_match('/^[=+\-@\t\r]/', $str)) {
        return "'" . $str;
    }
    return $str;
}
