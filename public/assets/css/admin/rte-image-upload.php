<?php
// Opt-in JPEG/PNG processing endpoint. Existing rte-upload.php retains GIF/WebP support.
require_once __DIR__ . '/image-policy.php';
require_once __DIR__ . '/storage-policy.php';
require_once __DIR__ . '/image-store.php';
header('Content-Type: text/plain; charset=utf-8');
try {
    // Configure this on the server; do not take capabilities from the request.
    rte_storage_demand('upload');
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') throw new RuntimeException('POST required');
    $file = isset($_FILES['fileforphp']) ? $_FILES['fileforphp'] : null;
    if (!is_array($file) || !isset($file['error'], $file['tmp_name']) || !is_string($file['tmp_name']) || $file['error'] !== UPLOAD_ERR_OK) {
        throw new RuntimeException('Upload failed or exceeded server limit');
    }
    if (!is_uploaded_file($file['tmp_name'])) throw new RuntimeException('Invalid upload');
    if (filesize($file['tmp_name']) > 4000000) throw new RuntimeException('Image exceeds byte limit');
    $output = rte_process_image(file_get_contents($file['tmp_name']), 'resize', 1920, 1080);
    $name = rte_store_png(__DIR__ . '/processedimages', $output);
    echo 'READY:processedimages/' . $name;
} catch (Exception $error) {
    http_response_code(400);
    echo 'ERROR:' . $error->getMessage();
}
