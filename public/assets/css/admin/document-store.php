<?php
require_once __DIR__ . '/image-store.php';
require_once __DIR__ . '/sanitize-html.php';
const RTE_DOCUMENT_MAX_BYTES = 1000000;
// Keep raw documents outside the web root, even when the demo is a subdirectory.
// This does not authenticate document.php: the host still owns access control.
function rte_document_private_root($webRoot, $demoDirectory, $configured = null)
{
    if (!is_string($webRoot) || $webRoot === '') throw new RuntimeException('Web root required');
    $webRoot = realpath($webRoot);
    $demoDirectory = is_string($demoDirectory) ? realpath($demoDirectory) : false;
    if ($webRoot === false || !is_dir($webRoot) || $demoDirectory === false || !is_dir($demoDirectory))
        throw new RuntimeException('Canonical web and demo roots required');
    $webRoot = rtrim(str_replace('\\', '/', $webRoot), '/');
    if ($configured === null || $configured === false || $configured === '') {
        if ($webRoot === '' || preg_match('~^[A-Za-z]:$~', $webRoot))
            throw new RuntimeException('Private document directory must be configured');
        $configured = dirname($webRoot) . '/rte-php-demo-private-' . substr(hash('sha256', $demoDirectory), 0, 16);
    }
    if (!is_string($configured) || !preg_match('~^(?:[A-Za-z]:[\\\\/]|/)~', $configured))
        throw new RuntimeException('Absolute private document root required');
    $root = rtrim(str_replace('\\', '/', $configured), '/');
    if ($root === '' || preg_match('~^[A-Za-z]:$~', $root) || strpos($root, '//') !== false || preg_match('~(?:^|/)\.{1,2}(?:/|$)~', $root))
        throw new RuntimeException('Canonical local document root required');
    $comparisonRoot = DIRECTORY_SEPARATOR === '\\' ? strtolower($root) : $root;
    $comparisonWeb = DIRECTORY_SEPARATOR === '\\' ? strtolower($webRoot) : $webRoot;
    if ($comparisonWeb === '' || $comparisonRoot === $comparisonWeb || strpos($comparisonRoot, $comparisonWeb . '/') === 0)
        throw new RuntimeException('Document root must be outside the web root');
    rte_storage_reject_links($root);
    if (file_exists($root) && !is_dir($root)) throw new RuntimeException('Document root must be a directory');
    return $root;
}
// Absolute, service-owned local directory; one shared document, not per-user storage.
function rte_document_store($root, $html = null, &$exists = null)
{
    if (!preg_match('~^(?:[A-Za-z]:[\\\\/]|/)~', $root)) throw new RuntimeException('Absolute root required');
    rte_storage_reject_links($root);
    if (!is_dir($root) && !@mkdir($root, 0700, true) && !is_dir($root)) throw new RuntimeException('Storage unavailable');
    rte_storage_reject_links($root);
    $path = $root . '/document.html';
    $lock = $root . '/.document.lock';
    rte_storage_reject_links($lock);
    $gate = @fopen($lock, 'c+b');
    if ($gate === false) throw new RuntimeException('Storage unavailable');
    $temporary = null;
    try {
        if (!flock($gate, LOCK_EX | LOCK_NB)) throw new RuntimeException('Storage busy');
        rte_storage_reject_links($path);
        $exists = file_exists($path);
        if ($html === null) {
            if (!file_exists($path)) return '';
            $input = @fopen($path, 'rb');
            if ($input === false) throw new RuntimeException('Read failed');
            try { $value = stream_get_contents($input, RTE_DOCUMENT_MAX_BYTES + 1); }
            finally { fclose($input); }
            if ($value === false || strlen($value) > RTE_DOCUMENT_MAX_BYTES) throw new RuntimeException('Stored document exceeds limit');
            $clean = rte_sanitize_html($value);
            if (strlen($clean) > RTE_DOCUMENT_MAX_BYTES) throw new RuntimeException('Stored document exceeds limit');
            return $clean;
        }
        if (!is_string($html) || strlen($html) > RTE_DOCUMENT_MAX_BYTES) throw new InvalidArgumentException('Document exceeds limit');
        $clean = rte_sanitize_html($html);
        if (strlen($clean) > RTE_DOCUMENT_MAX_BYTES) throw new InvalidArgumentException('Document exceeds limit');
        $temporary = $root . '/.document-' . bin2hex(random_bytes(16)) . '.tmp';
        $output = @fopen($temporary, 'xb');
        if ($output === false) throw new RuntimeException('Write failed');
        try {
            $offset = 0;
            while ($offset < strlen($clean)) {
                $written = fwrite($output, substr($clean, $offset));
                if ($written === false || $written === 0) throw new RuntimeException('Write failed');
                $offset += $written;
            }
            if (!fflush($output)) throw new RuntimeException('Flush failed');
            if (function_exists('fsync') && !fsync($output)) throw new RuntimeException('Sync failed');
        } finally { fclose($output); }
        // Never delete the last good document before attempting replacement.
        if (!@rename($temporary, $path)) throw new RuntimeException('Replacement failed');
        $temporary = null;
        return $clean;
    } finally {
        if ($temporary !== null && is_file($temporary)) @unlink($temporary);
        flock($gate, LOCK_UN);
        fclose($gate);
        // Keep the lock inode so concurrent writers use the same lock.
    }
}
