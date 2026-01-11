<?php
// Frontend content loader - connects frontend pages to database

// Include path configuration
if (file_exists(__DIR__ . '/../config/paths.php')) {
    require_once __DIR__ . '/../config/paths.php';
}

// Database configuration - Load from config if exists, otherwise use defaults
if (file_exists(__DIR__ . '/../config/database-config.php')) {
    require_once __DIR__ . '/../config/database-config.php';
} else {
    // Default configuration (works for both local and production)
    // These can be overridden in database-config.php
    if (!defined('DB_HOST')) define('DB_HOST', 'localhost');
    if (!defined('DB_USER')) define('DB_USER', 'root');
    if (!defined('DB_PASS')) define('DB_PASS', '');
    if (!defined('DB_NAME')) define('DB_NAME', 'careline_cms');
}

// Get database connection
function getContentDB() {
    static $conn = null;
    if ($conn === null) {
        // Suppress errors to allow graceful fallback
        $conn = @new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
        if ($conn->connect_error) {
            // If database doesn't exist, return null (fallback to static content)
            // Don't display errors - just return null for graceful degradation
            error_log("Database connection failed: " . $conn->connect_error);
            return null;
        }
        // Set charset to UTF-8
        $conn->set_charset("utf8mb4");
    }
    return $conn;
}

// Get page content from database
function getPageContentFromDB($pageName, $sectionName = null) {
    $conn = getContentDB();
    if (!$conn) {
        return null;
    }
    
    // Get page ID
    $pageQuery = $conn->prepare("SELECT id FROM pages WHERE page_name = ?");
    if (!$pageQuery) {
        return null;
    }
    
    $pageQuery->bind_param("s", $pageName);
    $pageQuery->execute();
    $pageResult = $pageQuery->get_result();
    
    if ($pageResult->num_rows === 0) {
        return null;
    }
    
    $pageRow = $pageResult->fetch_assoc();
    $pageId = $pageRow['id'];
    
    if ($sectionName) {
        // Get specific section
        $sectionQuery = $conn->prepare("SELECT * FROM content_sections WHERE page_id = ? AND section_name = ?");
        if (!$sectionQuery) {
            return null;
        }
        $sectionQuery->bind_param("is", $pageId, $sectionName);
        $sectionQuery->execute();
        $result = $sectionQuery->get_result();
        if ($result->num_rows > 0) {
            $section = $result->fetch_assoc();
            $section['content_data'] = json_decode($section['content_data'], true);
            return $section;
        }
        return null;
    } else {
        // Get all sections for page
        $sectionsQuery = $conn->prepare("SELECT * FROM content_sections WHERE page_id = ? ORDER BY display_order");
        if (!$sectionsQuery) {
            return null;
        }
        $sectionsQuery->bind_param("i", $pageId);
        $sectionsQuery->execute();
        $result = $sectionsQuery->get_result();
        $sections = [];
        while ($row = $result->fetch_assoc()) {
            $row['content_data'] = json_decode($row['content_data'], true);
            $sections[$row['section_name']] = $row;
        }
        return $sections;
    }
}

// Get cards for a section
function getSectionCardsFromDB($sectionId) {
    $conn = getContentDB();
    if (!$conn) {
        return [];
    }
    
    $query = $conn->prepare("SELECT * FROM cards WHERE section_id = ? ORDER BY display_order");
    if (!$query) {
        return [];
    }
    
    $query->bind_param("i", $sectionId);
    $query->execute();
    $result = $query->get_result();
    $cards = [];
    while ($row = $result->fetch_assoc()) {
        $cards[] = $row;
    }
    return $cards;
}

// Helper function to get content with fallback
function getContent($pageName, $sectionName, $field, $default = '') {
    try {
        $section = getPageContentFromDB($pageName, $sectionName);
        if ($section && isset($section['content_data'][$field])) {
            return htmlspecialchars($section['content_data'][$field]);
        }
    } catch (Exception $e) {
        // Silently fall back to default if database error occurs
        error_log("Content loading error: " . $e->getMessage());
    }
    return $default;
}

// Get all content for a section
function getSectionContent($pageName, $sectionName) {
    try {
        $section = getPageContentFromDB($pageName, $sectionName);
        if ($section && isset($section['content_data'])) {
            return $section['content_data'];
        }
    } catch (Exception $e) {
        // Silently fall back to empty array if database error occurs
        error_log("Section content loading error: " . $e->getMessage());
    }
    return [];
}

// Get section with cards
function getSectionWithCards($pageName, $sectionName) {
    try {
        $section = getPageContentFromDB($pageName, $sectionName);
        if (!$section) {
            return null;
        }
        
        // content_data is already decoded in getPageContentFromDB()
        // Only decode if it's still a string (shouldn't happen, but safety check)
        if (is_string($section['content_data'])) {
            $section['content_data'] = json_decode($section['content_data'], true);
        }
        
        $section['cards'] = getSectionCardsFromDB($section['id']);
        
        return $section;
    } catch (Exception $e) {
        // Silently return null if database error occurs
        error_log("Section with cards loading error: " . $e->getMessage());
        return null;
    }
}
?>

