<?php
/**
 * Database Configuration Example
 * 
 * COPY THIS FILE TO database-config.php AND UPDATE WITH YOUR PRODUCTION CREDENTIALS
 * 
 * DO NOT commit database-config.php to version control - keep it secure
 */

// Production Database Configuration
// Update these values with your actual production database credentials

define('DB_HOST', 'localhost');        // Your database host (e.g., 'localhost' or 'db.example.com')
define('DB_USER', 'your_db_username'); // Your database username
define('DB_PASS', 'your_db_password'); // Your database password
define('DB_NAME', 'careline_cms');     // Your database name

/**
 * Instructions:
 * 1. Copy this file: cp database-config.example.php database-config.php
 * 2. Edit database-config.php with your actual production database credentials
 * 3. Make sure database-config.php is in .gitignore (do not commit it)
 * 4. The database-config.php file will override the default localhost settings
 */

?>
