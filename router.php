<?php
/**
 * ACMESGA 2027 - Local PHP Development Router
 * Supports both root (http://127.0.0.1:8080/) and subdirectory URLs
 * (/ACMESGA/ and /ACMESGA-2027/) to mirror institutional Apache hosting.
 */

$uri = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH);
$uri = rawurldecode($uri);

// Strip optional institutional subdirectory prefixes during local testing
foreach (['/ACMESGA-2027', '/ACMESGA'] as $prefix) {
    if ($uri === $prefix || strpos($uri, $prefix . '/') === 0) {
        $uri = substr($uri, strlen($prefix));
        if ($uri === '' || $uri === false) {
            $uri = '/';
        }
        break;
    }
}

// Block sensitive directories from being served publicly in local dev
$blockedPrefixes = [
    '/backups',
    '/source_materials',
    '/documentation',
    '/tests',
    '/scripts',
    '/database',
    '/delivery',
    '/.git',
];
foreach ($blockedPrefixes as $blocked) {
    if (stripos($uri, $blocked) === 0) {
        http_response_code(403);
        echo '403 Forbidden';
        exit;
    }
}
if (preg_match('/\.(sql|sqlite|sqlite3|md|tar\.gz|log|env)$/i', $uri)) {
    http_response_code(403);
    echo '403 Forbidden';
    exit;
}

$docRoot = __DIR__;
$filePath = realpath($docRoot . $uri);

// Serve existing static asset safely inside docRoot
if ($uri !== '/' && $filePath !== false && strpos($filePath, $docRoot) === 0 && is_file($filePath)) {
    // Let PHP built-in server handle PHP files directly
    if (pathinfo($filePath, PATHINFO_EXTENSION) === 'php') {
        require $filePath;
        exit;
    }
    return false;
}

// Default directory index -> index.php (full-stack PHP entry point)
if ($uri === '/' || is_dir($docRoot . $uri)) {
    $indexPhp = rtrim($docRoot . $uri, '/') . '/index.php';
    if (is_file($indexPhp)) {
        require $indexPhp;
        exit;
    }
}

// Legacy PHP redirects mapped to new endpoints
$legacyRedirects = [
    '/cfp.php' => '/call-for-papers.php',
    '/registration.php' => '/register.php',
    '/contact.php' => '/venue-contact.php',
];
if (isset($legacyRedirects[$uri])) {
    header('Location: ' . $legacyRedirects[$uri], true, 301);
    exit;
}

http_response_code(404);
echo '<!DOCTYPE html><html lang="en"><head><meta charset="UTF-8"><title>404 Not Found | ACMESGA 2027</title></head><body style="background:#080A08;color:#F5F5F5;font-family:sans-serif;padding:3rem;text-align:center;"><h1>404 - Page Not Found</h1><p><a href="/" style="color:#A3FF00;">Return to ACMESGA 2027 Home</a></p></body></html>';
