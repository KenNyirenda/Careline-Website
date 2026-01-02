<?php
require_once '../config/config.php';
requireLogin();
require_once '../includes/functions.php';

header('Content-Type: application/json');

$method = $_SERVER['REQUEST_METHOD'];
$action = $_GET['action'] ?? '';

if ($method === 'GET' && $action === 'list') {
    $sectionId = intval($_GET['section_id'] ?? 0);
    if ($sectionId > 0) {
        $cards = getSectionCards($sectionId);
        echo json_encode(['success' => true, 'cards' => $cards]);
    } else {
        echo json_encode(['success' => false, 'message' => 'Invalid section ID']);
    }
    exit;
}

if ($method === 'POST' && $action === 'save') {
    $sectionId = intval($_POST['section_id'] ?? 0);
    $cardId = isset($_POST['card_id']) ? intval($_POST['card_id']) : null;
    
    $cardData = [
        'title' => sanitizeInput($_POST['title'] ?? ''),
        'description' => sanitizeInput($_POST['description'] ?? ''),
        'image' => sanitizeInput($_POST['image'] ?? ''),
        'link' => sanitizeInput($_POST['link'] ?? ''),
        'order' => intval($_POST['order'] ?? 0)
    ];
    
    if ($sectionId > 0) {
        saveCard($sectionId, $cardData, $cardId);
        echo json_encode(['success' => true, 'message' => 'Card saved successfully']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Invalid section ID']);
    }
    exit;
}

if ($method === 'DELETE' || ($method === 'POST' && $action === 'delete')) {
    $cardId = intval($_POST['card_id'] ?? $_GET['card_id'] ?? 0);
    if ($cardId > 0) {
        deleteCard($cardId);
        echo json_encode(['success' => true, 'message' => 'Card deleted successfully']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Invalid card ID']);
    }
    exit;
}

echo json_encode(['success' => false, 'message' => 'Invalid action']);
?>

