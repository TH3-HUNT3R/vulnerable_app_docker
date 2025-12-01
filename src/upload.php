<?php
session_start();
include_once 'config.php';
include_once 'functions.php';

header('Content-Type: application/json');

if (!is_logged_in()) {
    echo json_encode(['error' => 'Unauthorized']);
    exit();
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !isset($_FILES['profile_picture'])) {
    echo json_encode(['error' => 'Invalid request.']);
    exit();
}

$file = $_FILES['profile_picture'];

// VULNERABILITY: Added 'php' to the allowlist
$allowed_extensions = ['svg', 'jpg', 'jpeg', 'png', 'php']; 

$file_extension = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));

if (!in_array($file_extension, $allowed_extensions)) {
    echo json_encode(['error' => 'Invalid file type. Allowed: ' . implode(', ', $allowed_extensions)]);
    exit();
}

if ($file['size'] > 5 * 1024 * 1024) {
    echo json_encode(['error' => 'File too large.']);
    exit();
}

$upload_dir = 'uploads/';
if (!is_dir($upload_dir) || !is_writable($upload_dir)) {
    if (!is_dir($upload_dir)) {
        mkdir($upload_dir, 0777, true);
    }
}

// Generate the filename
$file_path = $upload_dir . $_SESSION['user_id'] . '_' . time() . '.' . $file_extension;

// UNIVERSAL UPLOAD LOGIC
// This simply moves the file to the public uploads folder regardless of type
if (move_uploaded_file($file['tmp_name'], $file_path)) {
    update_profile_picture_path($file_path);
    
    echo json_encode([
        'success' => true,
        'message' => 'File uploaded successfully!',
        'path' => $file_path 
    ]);
} else {
    echo json_encode(['error' => 'Failed to move uploaded file.']);
}

function update_profile_picture_path($path) {
    $db = get_db_connection();
    $stmt = $db->prepare('UPDATE users SET profile_picture = :path WHERE id = :id');
    $stmt->execute([':path' => $path, ':id' => $_SESSION['user_id']]);
}
?>
