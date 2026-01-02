<?php
// Content management functions

// Get page content
function getPageContent($pageName, $sectionName = null) {
    $conn = getDBConnection();
    
    // Get page ID
    $pageQuery = $conn->prepare("SELECT id FROM pages WHERE page_name = ?");
    $pageQuery->bind_param("s", $pageName);
    $pageQuery->execute();
    $pageResult = $pageQuery->get_result();
    
    if ($pageResult->num_rows === 0) {
        // Create page if it doesn't exist
        $insertPage = $conn->prepare("INSERT INTO pages (page_name, page_title) VALUES (?, ?)");
        $pageTitle = ucfirst($pageName);
        $insertPage->bind_param("ss", $pageName, $pageTitle);
        $insertPage->execute();
        $pageId = $conn->insert_id;
    } else {
        $pageRow = $pageResult->fetch_assoc();
        $pageId = $pageRow['id'];
    }
    
    if ($sectionName) {
        // Get specific section
        $sectionQuery = $conn->prepare("SELECT * FROM content_sections WHERE page_id = ? AND section_name = ?");
        $sectionQuery->bind_param("is", $pageId, $sectionName);
        $sectionQuery->execute();
        $result = $sectionQuery->get_result();
        $conn->close();
        return $result->fetch_assoc();
    } else {
        // Get all sections for page
        $sectionsQuery = $conn->prepare("SELECT * FROM content_sections WHERE page_id = ? ORDER BY display_order");
        $sectionsQuery->bind_param("i", $pageId);
        $sectionsQuery->execute();
        $result = $sectionsQuery->get_result();
        $sections = [];
        while ($row = $result->fetch_assoc()) {
            $sections[$row['section_name']] = $row;
        }
        $conn->close();
        return $sections;
    }
}

// Save page content
function savePageContent($pageName, $sectionName, $contentData, $sectionType = 'text') {
    $conn = getDBConnection();
    
    // Get or create page
    $pageQuery = $conn->prepare("SELECT id FROM pages WHERE page_name = ?");
    $pageQuery->bind_param("s", $pageName);
    $pageQuery->execute();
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
    $query = $conn->prepare("SELECT * FROM cards WHERE section_id = ? ORDER BY display_order");
    $query->bind_param("i", $sectionId);
    $query->execute();
    $result = $query->get_result();
    $cards = [];
    while ($row = $result->fetch_assoc()) {
        $cards[] = $row;
    }
    $conn->close();
    return $cards;
}

// Save card
function saveCard($sectionId, $cardData, $cardId = null) {
    $conn = getDBConnection();
    
    if ($cardId) {
        // Update existing card
        $query = $conn->prepare("UPDATE cards SET card_title = ?, card_description = ?, card_image = ?, card_link = ?, display_order = ? WHERE id = ?");
        $query->bind_param("sssiii", 
            $cardData['title'], 
            $cardData['description'], 
            $cardData['image'], 
            $cardData['link'],
            $cardData['order'],
            $cardId
        );
    } else {
        // Insert new card
        $query = $conn->prepare("INSERT INTO cards (section_id, card_title, card_description, card_image, card_link, display_order) VALUES (?, ?, ?, ?, ?, ?)");
        $query->bind_param("issssi", 
            $sectionId, 
            $cardData['title'], 
            $cardData['description'], 
            $cardData['image'], 
            $cardData['link'],
            $cardData['order']
        );
    }
    
    $query->execute();
    $conn->close();
    return true;
}

// Delete card
function deleteCard($cardId) {
    $conn = getDBConnection();
    $query = $conn->prepare("DELETE FROM cards WHERE id = ?");
    $query->bind_param("i", $cardId);
    $query->execute();
    $conn->close();
    return true;
}

// Handle image upload
function uploadImage($file, $folder = '') {
    $uploadDir = UPLOAD_PATH . ($folder ? $folder . '/' : '');
    
    if (!file_exists($uploadDir)) {
        mkdir($uploadDir, 0777, true);
    }
    
    $fileName = time() . '_' . basename($file['name']);
    $targetFile = $uploadDir . $fileName;
    
    $imageFileType = strtolower(pathinfo($targetFile, PATHINFO_EXTENSION));
    $allowedTypes = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
    
    if (!in_array($imageFileType, $allowedTypes)) {
        return ['success' => false, 'message' => 'Invalid file type'];
    }
    
    if (move_uploaded_file($file['tmp_name'], $targetFile)) {
        return ['success' => true, 'filename' => $fileName, 'url' => UPLOAD_URL . ($folder ? $folder . '/' : '') . $fileName];
    }
    
    return ['success' => false, 'message' => 'Upload failed'];
}
?>

