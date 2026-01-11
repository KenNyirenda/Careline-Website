<?php
// Start output buffering to prevent headers already sent errors
if (!ob_get_level()) {
    ob_start();
}

// Start session only if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Include path configuration (if exists)
if (file_exists(dirname(dirname(__DIR__)) . '/config/paths.php')) {
    require_once dirname(dirname(__DIR__)) . '/config/paths.php';
} else {
    // Fallback: Auto-detect base paths
    $protocol = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') || $_SERVER['SERVER_PORT'] == 443 ? 'https' : 'http';
    $host = $_SERVER['HTTP_HOST'];
    $scriptName = $_SERVER['SCRIPT_NAME'] ?? '';
    
    // Calculate base URL (root of website)
    if (!defined('BASE_URL')) {
        define('BASE_URL', $protocol . '://' . $host . '/');
    }
    if (!defined('ADMIN_URL')) {
        // Admin URL is always base_url + admin/
        define('ADMIN_URL', $protocol . '://' . $host . '/admin/');
    }
}

// Upload path - save to root images folder for frontend access
// From admin/config/config.php, __DIR__ is admin/config/, so dirname(dirname(__DIR__)) is project root
$rootPath = dirname(dirname(__DIR__));
define('UPLOAD_PATH', $rootPath . DIRECTORY_SEPARATOR . 'images' . DIRECTORY_SEPARATOR);
// URL path relative to root for frontend access (accessible from website root)
define('UPLOAD_URL', 'images/');

// Include database configuration
require_once __DIR__ . '/database.php';

// Check if user is logged in
function isLoggedIn() {
    return isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in'] === true;
}

// Require login
function requireLogin() {
    if (!isLoggedIn()) {
        // Get current protocol and host
        $protocol = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') || $_SERVER['SERVER_PORT'] == 443 ? 'https' : 'http';
        $host = $_SERVER['HTTP_HOST'];
        
        // Build login URL - simpler approach
        $loginUrl = $protocol . '://' . $host . '/admin/login.php';
        
        header('Location: ' . $loginUrl);
        exit;
    }
}

// Get current page name from URL
function getCurrentPage() {
    return isset($_GET['page']) ? $_GET['page'] : 'home';
}

// Sanitize input
function sanitizeInput($data) {
    return htmlspecialchars(strip_tags(trim($data)));
}
