<?php
/**
 * Centralized path configuration for production hosting
 * This file automatically detects the correct base path based on the server environment
 */

// Determine if we're on localhost/development or production
$isLocalhost = in_array($_SERVER['HTTP_HOST'], ['localhost', '127.0.0.1']) || strpos($_SERVER['HTTP_HOST'], 'localhost:') !== false;

// Get the protocol (http or https)
$protocol = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') || $_SERVER['SERVER_PORT'] == 443 ? 'https' : 'http';

// Get the host
$host = $_SERVER['HTTP_HOST'];

// Always use root URL as base (don't use script path which might be in admin)
// BASE_URL should always be the website root, regardless of where we are
$basePath = '/';
$baseUrl = $protocol . '://' . $host . '/';

// For relative paths in includes (for images, CSS, JS)
// If we're in a subdirectory, we need to calculate relative path from current location
$requestUri = $_SERVER['REQUEST_URI'] ?? '';
$isAdmin = (strpos($requestUri, '/admin/') !== false || strpos($requestUri, 'admin/') !== false || strpos($_SERVER['SCRIPT_NAME'] ?? '', '/admin/') !== false);

// Determine relative base path for includes
if ($isAdmin) {
    // We're in admin directory, so base path is ../ for accessing root
    $relativeBasePath = '../';
} else {
    // We're in root, so base path is empty
    $relativeBasePath = '';
}

// Define constants if not already defined
if (!defined('BASE_URL')) {
    define('BASE_URL', $baseUrl);
}

if (!defined('BASE_PATH')) {
    define('BASE_PATH', $relativeBasePath);
}

// For backward compatibility with BASE_PATH_404
if (!defined('BASE_PATH_404')) {
    define('BASE_PATH_404', $relativeBasePath);
}

// Admin URL - always root + admin/ regardless of where we are
if (!defined('ADMIN_URL')) {
    // Always use root URL + admin/ (don't append if we're already in admin)
    $adminUrl = $protocol . '://' . $host . '/admin/';
    define('ADMIN_URL', $adminUrl);
}
?>
