<?php
/**
 * upload_image.php — Central AJAX image uploader for the Noiseus admin panel.
 * Returns JSON: { success: true, url: "..." } or { success: false, error: "..." }
 */
require_once 'includes/admin_header.php'; // gives us $conn and session check

header('Content-Type: application/json');

// Security: only accept POST with the right key
if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !isset($_FILES['admin_image'])) {
    echo json_encode(['success' => false, 'error' => 'Invalid request.']);
    exit;
}

$file   = $_FILES['admin_image'];
$allowed = ['image/jpeg', 'image/png', 'image/webp', 'image/gif'];
$maxSize = 5 * 1024 * 1024; // 5 MB

// Validate mime type
$finfo = finfo_open(FILEINFO_MIME_TYPE);
$mime  = finfo_file($finfo, $file['tmp_name']);
finfo_close($finfo);

if (!in_array($mime, $allowed)) {
    echo json_encode(['success' => false, 'error' => 'Only JPG, PNG, WebP, and GIF files are allowed.']);
    exit;
}

if ($file['size'] > $maxSize) {
    echo json_encode(['success' => false, 'error' => 'File must be under 5 MB.']);
    exit;
}

// Make sure the uploads directory exists
$uploadDir = __DIR__ . '/../assets/uploads/';
if (!is_dir($uploadDir)) {
    mkdir($uploadDir, 0755, true);
}

// Give the file a safe, unique name
$ext      = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
$safeName = uniqid('img_', true) . '.' . $ext;
$destPath = $uploadDir . $safeName;

if (!move_uploaded_file($file['tmp_name'], $destPath)) {
    echo json_encode(['success' => false, 'error' => 'Server could not save the file. Check folder permissions.']);
    exit;
}

// Return the public URL — detect base path dynamically
$protocol = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
$host     = $_SERVER['HTTP_HOST'];
// Walk up from /admin/ to get project root
$adminDir = str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME']));
$rootDir  = rtrim(dirname($adminDir), '/');
$publicUrl = "$protocol://$host$rootDir/assets/uploads/$safeName";

echo json_encode(['success' => true, 'url' => $publicUrl]);
exit;
?>
