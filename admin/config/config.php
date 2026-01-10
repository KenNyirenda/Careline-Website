<?php
session_start();

// Base paths - Adjust these to match your server setup
$protocol = isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? 'https' : 'http';
$host = $_SERVER['HTTP_HOST'];
$scriptPath = dirname(dirname($_SERVER['SCRIPT_NAME']));
define('BASE_URL', $protocol . '://' . $host . $scriptPath . '/');
define('ADMIN_URL', BASE_URL . 'admin/');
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
        header('Location: ' . ADMIN_URL . 'login.php');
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
?>

