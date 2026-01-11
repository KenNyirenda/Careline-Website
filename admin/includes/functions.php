<?php
// Content management functions

// Get page content
function getPageContent($pageName, $sectionName = null) {
    $conn = getDBConnection();
    if (!$conn) {
        error_log("getPageContent: Database connection failed");
        return null;
    }
    
    // Get page ID
    $pageQuery = @$conn->prepare("SELECT id FROM pages WHERE page_name = ?");
    if (!$pageQuery) {
        error_log("getPageContent: Failed to prepare query");
        return null;
    }
    $pageQuery->bind_param("s", $pageName);
    @$pageQuery->execute();
    $pageResult = $pageQuery->get_result();
    
    if (!$pageResult || $pageResult->num_rows === 0) {
        // Create page if it doesn't exist
        $insertPage = @$conn->prepare("INSERT INTO pages (page_name, page_title) VALUES (?, ?)");
        if ($insertPage) {
            $pageTitle = ucfirst($pageName);
            $insertPage->bind_param("ss", $pageName, $pageTitle);
            @$insertPage->execute();
            $pageId = $conn->insert_id;
        } else {
            error_log("getPageContent: Failed to create page");
            $conn->close();
            return null;
        }
    } else {
        $pageRow = $pageResult->fetch_assoc();
        $pageId = $pageRow['id'];
    }
    
    if ($sectionName) {
        // Get specific section
        $sectionQuery = @$conn->prepare("SELECT * FROM content_sections WHERE page_id = ? AND section_name = ?");
        if (!$sectionQuery) {
            error_log("getPageContent: Failed to prepare section query");
            $conn->close();
            return null;
        }
        $sectionQuery->bind_param("is", $pageId, $sectionName);
        @$sectionQuery->execute();
        $result = $sectionQuery->get_result();
        $section = $result ? $result->fetch_assoc() : null;
        $conn->close();
        return $section;
    } else {
        // Get all sections for page
        $sectionsQuery = @$conn->prepare("SELECT * FROM content_sections WHERE page_id = ? ORDER BY display_order");
        if (!$sectionsQuery) {
            error_log("getPageContent: Failed to prepare sections query");
            $conn->close();
            return [];
        }
        $sectionsQuery->bind_param("i", $pageId);
        @$sectionsQuery->execute();
        $result = $sectionsQuery->get_result();
        $sections = [];
        if ($result) {
            while ($row = $result->fetch_assoc()) {
                $sections[$row['section_name']] = $row;
            }
        }
        $conn->close();
        return $sections;
    }
}

// Save page content
function savePageContent($pageName, $sectionName, $contentData, $sectionType = 'text') {
    $conn = getDBConnection();
    if (!$conn) {
        error_log("savePageContent: Database connection failed");
        return false;
    }
    
    // Get or create page
    $pageQuery = @$conn->prepare("SELECT id FROM pages WHERE page_name = ?");
    if (!$pageQuery) {
        error_log("savePageContent: Failed to prepare page query");
        $conn->close();
        return false;
    }
    $pageQuery->bind_param("s", $pageName);
    @$pageQuery->execute();
    $pageResult = $pageQuery->get_result();
    
    if ($pageResult->num_rows === 0) {
        $insertPage = $conn->prepare("INSERT INTO pages (page_name, page_title) VALUES (?, ?)");
        $pageTitle = ucfirst($pageName);
        $insertPage->bind_param("ss", $pageName, $pageTitle);
        $insertPage->execute();
        $pageId = $conn->insert_id;
    } else {
        $pageRow = $pageResult->fetch_assoc();
        $pageId = $pageRow['id'];
    }
    
    // Check if section exists
    $checkQuery = $conn->prepare("SELECT id FROM content_sections WHERE page_id = ? AND section_name = ?");
    $checkQuery->bind_param("is", $pageId, $sectionName);
    $checkQuery->execute();
    $checkResult = $checkQuery->get_result();
    
    $contentJson = json_encode($contentData);
    
    if ($checkResult->num_rows > 0) {
        // Update existing section
        $updateQuery = $conn->prepare("UPDATE content_sections SET content_data = ?, section_type = ? WHERE page_id = ? AND section_name = ?");
        $updateQuery->bind_param("ssis", $contentJson, $sectionType, $pageId, $sectionName);
        $updateQuery->execute();
    } else {
        // Insert new section
        $insertQuery = $conn->prepare("INSERT INTO content_sections (page_id, section_name, section_type, content_data) VALUES (?, ?, ?, ?)");
        $insertQuery->bind_param("isss", $pageId, $sectionName, $sectionType, $contentJson);
        $insertQuery->execute();
    }
    
    $conn->close();
    return true;
}

// Get cards for a section
function getSectionCards($sectionId) {
    $conn = getDBConnection();
    if (!$conn) {
        error_log("getSectionCards: Database connection failed");
        return [];
    }
    $query = @$conn->prepare("SELECT * FROM cards WHERE section_id = ? ORDER BY display_order");
    if (!$query) {
        error_log("getSectionCards: Failed to prepare query");
        $conn->close();
        return [];
    }
    $query->bind_param("i", $sectionId);
    @$query->execute();
    $result = $query->get_result();
    $cards = [];
    if ($result) {
        while ($row = $result->fetch_assoc()) {
            $cards[] = $row;
        }
    }
    $conn->close();
    return $cards;
}

// Save card
function saveCard($sectionId, $cardData, $cardId = null) {
    $conn = getDBConnection();
    if (!$conn) {
        error_log("saveCard: Database connection failed");
        return false;
    }
    
    if ($cardId) {
        // Update existing card
        $query = @$conn->prepare("UPDATE cards SET card_title = ?, card_description = ?, card_image = ?, card_link = ?, display_order = ? WHERE id = ?");
        if (!$query) {
            error_log("saveCard: Failed to prepare update query");
            $conn->close();
            return false;
        }
        $query->bind_param("ssssii", 
            $cardData['title'], 
            $cardData['description'], 
            $cardData['image'], 
            $cardData['link'],
            $cardData['order'],
            $cardId
        );
    } else {
        // Insert new card
        $query = @$conn->prepare("INSERT INTO cards (section_id, card_title, card_description, card_image, card_link, display_order) VALUES (?, ?, ?, ?, ?, ?)");
        if (!$query) {
            error_log("saveCard: Failed to prepare insert query");
            $conn->close();
            return false;
        }
        $query->bind_param("issssi", 
            $sectionId, 
            $cardData['title'], 
            $cardData['description'], 
            $cardData['image'], 
            $cardData['link'],
            $cardData['order']
        );
    }
    
    $success = @$query->execute();
    if (!$success) {
        error_log("saveCard: Query execution failed: " . $conn->error);
    }
    $query->close();
    $conn->close();
    return $success;
}

// Delete card
function deleteCard($cardId) {
    $conn = getDBConnection();
    if (!$conn) {
        error_log("deleteCard: Database connection failed");
        return false;
    }
    $query = @$conn->prepare("DELETE FROM cards WHERE id = ?");
    if (!$query) {
        error_log("deleteCard: Failed to prepare query");
        $conn->close();
        return false;
    }
    $query->bind_param("i", $cardId);
    $success = @$query->execute();
    $query->close();
    $conn->close();
    return $success;
}

// Handle image upload
function uploadImage($file, $folder = '') {
    // Ensure UPLOAD_PATH is defined (should be defined in config.php)
    if (!defined('UPLOAD_PATH')) {
        // Fallback: calculate from admin/includes/ location
        $rootPath = dirname(dirname(__DIR__));
        $uploadDir = $rootPath . DIRECTORY_SEPARATOR . 'images' . DIRECTORY_SEPARATOR;
    } else {
        $uploadDir = UPLOAD_PATH;
    }
    
    // Add subfolder if specified (e.g., 'icons' for icons folder)
    if ($folder) {
        $uploadDir .= $folder . DIRECTORY_SEPARATOR;
    }
    
    // Normalize path separators
    $uploadDir = str_replace(['/', '\\'], DIRECTORY_SEPARATOR, $uploadDir);
    
    // Create directory if it doesn't exist
    if (!file_exists($uploadDir)) {
        if (!@mkdir($uploadDir, 0777, true)) {
            return ['success' => false, 'message' => 'Failed to create upload directory. Path: ' . $uploadDir];
        }
    }
    
    // Check if directory is writable
    if (!is_writable($uploadDir)) {
        return ['success' => false, 'message' => 'Upload directory is not writable. Path: ' . $uploadDir];
    }
    
    // Validate file
    if (!isset($file['tmp_name']) || !is_uploaded_file($file['tmp_name'])) {
        return ['success' => false, 'message' => 'Invalid file upload'];
    }
    
    // Check file size (10MB limit)
    if ($file['size'] > 10 * 1024 * 1024) {
        return ['success' => false, 'message' => 'File size exceeds 10MB limit'];
    }
    
    // Sanitize filename - preserve extension but clean name
    $originalName = basename($file['name']);
    $extension = strtolower(pathinfo($originalName, PATHINFO_EXTENSION));
    $nameWithoutExt = preg_replace('/[^a-zA-Z0-9_-]/', '_', pathinfo($originalName, PATHINFO_FILENAME));
    $fileName = time() . '_' . $nameWithoutExt . '.' . $extension;
    $targetFile = $uploadDir . $fileName;
    
    // Validate file type
    $allowedTypes = ['jpg', 'jpeg', 'png', 'gif', 'webp', 'svg'];
    
    if (!in_array($extension, $allowedTypes)) {
        return ['success' => false, 'message' => 'Invalid file type. Allowed: ' . implode(', ', $allowedTypes)];
    }
    
    // Move uploaded file
    if (@move_uploaded_file($file['tmp_name'], $targetFile)) {
        // Verify file was actually moved
        if (!file_exists($targetFile)) {
            return ['success' => false, 'message' => 'File upload failed: file not found after move'];
        }
        
        // Determine URL path
        $urlPath = defined('UPLOAD_URL') ? UPLOAD_URL : 'images/';
        if ($folder) {
            $urlPath .= $folder . '/';
        }
        $urlPath .= $fileName;
        
        return [
            'success' => true, 
            'filename' => $fileName, 
            'url' => $urlPath
        ];
    }
    
    // Get last PHP error if move failed
    $error = error_get_last();
    $errorMsg = 'Failed to move uploaded file. ';
    if ($error && strpos($error['message'], 'move_uploaded_file') !== false) {
        $errorMsg .= $error['message'];
    } else {
        $errorMsg .= 'Check directory permissions. Path: ' . $targetFile;
    }
    
    return ['success' => false, 'message' => $errorMsg];
}
?>

