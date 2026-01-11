<?php
// Database configuration - Load from root config if exists, otherwise use defaults
if (file_exists(dirname(dirname(__DIR__)) . '/config/database-config.php')) {
    require_once dirname(dirname(__DIR__)) . '/config/database-config.php';
} else {
    // Default configuration (works for both local and production)
    // For production, create config/database-config.php with your production credentials
    if (!defined('DB_HOST')) define('DB_HOST', 'localhost');
    if (!defined('DB_USER')) define('DB_USER', 'root');
    if (!defined('DB_PASS')) define('DB_PASS', '');
    if (!defined('DB_NAME')) define('DB_NAME', 'careline_cms');
}

// Create database connection
function getDBConnection() {
    // Suppress connection errors to allow graceful handling
    $conn = @new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
    
    if ($conn->connect_error) {
        // Log error instead of dying - allow graceful fallback
        error_log("Database connection failed: " . $conn->connect_error);
        // Return null instead of dying to allow error handling
        return null;
    }
    
    // Set charset to UTF-8
    $conn->set_charset("utf8mb4");
    return $conn;
}

// Initialize database tables
function initDatabase() {
    try {
        $conn = @new mysqli(DB_HOST, DB_USER, DB_PASS);
        
        if ($conn->connect_error) {
            error_log("Database initialization failed: " . $conn->connect_error);
            return false;
        }
        
        // Create database if it doesn't exist
        @$conn->query("CREATE DATABASE IF NOT EXISTS " . DB_NAME);
        $conn->close();
        
        $conn = getDBConnection();
        if (!$conn) {
            return false;
        }
    
        // Create pages table
        @$conn->query("CREATE TABLE IF NOT EXISTS pages (
            id INT AUTO_INCREMENT PRIMARY KEY,
            page_name VARCHAR(50) UNIQUE NOT NULL,
            page_title VARCHAR(255),
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
        )");
        
        // Create content_sections table
        @$conn->query("CREATE TABLE IF NOT EXISTS content_sections (
            id INT AUTO_INCREMENT PRIMARY KEY,
            page_id INT NOT NULL,
            section_name VARCHAR(100) NOT NULL,
            section_type VARCHAR(50) NOT NULL,
            content_data TEXT,
            display_order INT DEFAULT 0,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
            FOREIGN KEY (page_id) REFERENCES pages(id) ON DELETE CASCADE,
            UNIQUE KEY unique_section (page_id, section_name)
        )");
        
        // Create cards table for dynamic card sections
        @$conn->query("CREATE TABLE IF NOT EXISTS cards (
            id INT AUTO_INCREMENT PRIMARY KEY,
            section_id INT NOT NULL,
            card_title VARCHAR(255),
            card_description TEXT,
            card_image VARCHAR(255),
            card_link VARCHAR(255),
            display_order INT DEFAULT 0,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
            FOREIGN KEY (section_id) REFERENCES content_sections(id) ON DELETE CASCADE
        )");
        
        // Create admin_users table
        @$conn->query("CREATE TABLE IF NOT EXISTS admin_users (
            id INT AUTO_INCREMENT PRIMARY KEY,
            username VARCHAR(50) UNIQUE NOT NULL,
            password VARCHAR(255) NOT NULL,
            email VARCHAR(100),
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        )");
        
        // Create default admin user (username: admin, password: admin123)
        $defaultPassword = password_hash('admin123', PASSWORD_DEFAULT);
        @$conn->query("INSERT IGNORE INTO admin_users (username, password, email) 
                      VALUES ('admin', '$defaultPassword', 'admin@careline.com')");
        
        $conn->close();
        return true;
    } catch (Exception $e) {
        error_log("Database initialization error: " . $e->getMessage());
        return false;
    }
}

// NOTE: Database initialization is now done on-demand (when admin panel is accessed)
// This prevents fatal errors during config file loading
// The database will be automatically initialized when you first access /admin/login.php
