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

// Check for upload errors
if ($_FILES['image']['error'] !== UPLOAD_ERR_OK) {
    $errorMessages = [
        UPLOAD_ERR_INI_SIZE => 'File exceeds upload_max_filesize directive',
        UPLOAD_ERR_FORM_SIZE => 'File exceeds MAX_FILE_SIZE directive',
        UPLOAD_ERR_PARTIAL => 'File was only partially uploaded',
        UPLOAD_ERR_NO_FILE => 'No file was uploaded',
        UPLOAD_ERR_NO_TMP_DIR => 'Missing temporary folder',
        UPLOAD_ERR_CANT_WRITE => 'Failed to write file to disk',
        UPLOAD_ERR_EXTENSION => 'PHP extension stopped the file upload'
    ];
    $errorMsg = $errorMessages[$_FILES['image']['error']] ?? 'Unknown upload error';
    echo json_encode(['success' => false, 'message' => $errorMsg]);
    exit;
}

$folder = isset($_POST['folder']) ? sanitizeInput($_POST['folder']) : '';
$result = uploadImage($_FILES['image'], $folder);

echo json_encode($result);
?>

