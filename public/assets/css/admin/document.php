<?php
// Local-only shared-document sample. Configure PHP/web-server body limits too.
require_once __DIR__ . '/document-store.php';
header('Content-Type: text/plain; charset=utf-8');
header('Cache-Control: no-store');
header('X-Content-Type-Options: nosniff');
$method = $_SERVER['REQUEST_METHOD'];
if ($method !== 'GET' && $method !== 'POST') {
    header('Allow: GET, POST');
    http_response_code(405);
    echo 'ERROR: GET or POST required';
    exit;
}
if ($method === 'POST' && isset($_SERVER['CONTENT_LENGTH']) && (int)$_SERVER['CONTENT_LENGTH'] > 4200000) {
    http_response_code(413);
    echo 'ERROR: Request exceeds limit';
    exit;
}
if ($method === 'POST' && (!isset($_POST['htmlcode']) || !is_string($_POST['htmlcode']))) {
    http_response_code(400);
    echo 'ERROR: htmlcode must be a string';
    exit;
}
try {
    $exists = false;
    $root = rte_document_private_root(isset($_SERVER['DOCUMENT_ROOT']) ? $_SERVER['DOCUMENT_ROOT'] : '', __DIR__, getenv('RTE_DOCUMENT_ROOT'));
    $html = rte_document_store($root, $method === 'POST' ? $_POST['htmlcode'] : null, $exists);
    if ($method === 'GET') header('X-RTE-Document-Exists: ' . ($exists ? '1' : '0'));
    echo $method === 'POST' ? 'OK' : $html;
} catch (InvalidArgumentException $error) {
    http_response_code(413);
    echo 'ERROR: Document exceeds limit';
} catch (Throwable $error) {
    http_response_code(503);
    echo 'ERROR: Document storage unavailable or busy; retry later';
}
