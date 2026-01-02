<?php
require_once '../config/config.php';
requireLogin();
require_once '../includes/functions.php';

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Invalid request method']);
    exit;
}

if (!isset($_FILES['image'])) {
    echo json_encode(['success' => false, 'message' => 'No file uploaded']);
    exit;
}

$folder = isset($_POST['folder']) ? sanitizeInput($_POST['folder']) : '';
$result = uploadImage($_FILES['image'], $folder);

echo json_encode($result);
?>

