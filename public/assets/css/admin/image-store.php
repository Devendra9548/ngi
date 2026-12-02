<?php
require_once __DIR__ . '/storage-policy.php';
// Service-owned local filesystem only; no distributed or per-user quota is implied.
function rte_storage_reject_links($path)
{
    $current = $path;
    while (true) {
        clearstatcache(true, $current);
        if (is_link($current)) throw new RuntimeException('Linked storage paths are not supported');
        // On Windows, is_link() can miss directory junctions. Reject canonical-path changes too.
        $actual = realpath($current);
        if ($actual !== false) {
            $expected = rtrim(str_replace('\\', '/', $current), '/');
            $actual = rtrim(str_replace('\\', '/', $actual), '/');
            if (DIRECTORY_SEPARATOR === '\\') {
                $expected = strtolower($expected);
                $actual = strtolower($actual);
            }
            if ($actual !== $expected) throw new RuntimeException('Linked or noncanonical storage path');
        }
        $parent = dirname($current);
        if ($parent === $current) break;
        $current = $parent;
    }
}
function rte_storage_usage($folder, $depth, &$entries)
{
    if ($depth > 32) throw new RuntimeException('Storage tree too deep');
    $total = 0;
    $names = scandir($folder);
    if ($names === false) throw new RuntimeException('Cannot inspect storage');
    foreach ($names as $name) {
        if ($name === '.' || $name === '..') continue;
        if (++$entries > 10000) throw new RuntimeException('Storage tree too large');
        $path = $folder . '/' . $name;
        rte_storage_reject_links($path);
        clearstatcache(true, $path);
        if (is_link($path)) throw new RuntimeException('Linked storage paths are not supported');
        if (is_dir($path)) $total += rte_storage_usage($path, $depth + 1, $entries);
        elseif (!is_file($path)) throw new RuntimeException('Unsupported storage entry');
        elseif ($depth !== 0 || $name !== '.rte-upload.lock') {
            $size = filesize($path);
            if ($size === false) throw new RuntimeException('Cannot inspect storage size');
            $total += $size;
        }
        if (!is_int($total)) throw new RuntimeException('Storage size overflow');
    }
    return $total;
}
function rte_store_png($root, $bytes, $quotaBytes = 100000000)
{
    rte_storage_demand('upload');
    $length = strlen($bytes);
    if ($length < 1 || $length > 4000000 || !is_int($quotaBytes) || $quotaBytes < 1)
        throw new RuntimeException('Invalid storage size');
    // Callers supply an absolute server-owned root, never a request path.
    if (!preg_match('~^(?:[A-Za-z]:[\\\\/]|/)~', $root))
        throw new RuntimeException('Absolute storage root required');
    rte_storage_reject_links($root);
    if (!is_dir($root) && !@mkdir($root, 0755, true) && !is_dir($root))
        throw new RuntimeException('Storage unavailable');
    rte_storage_reject_links($root);
    $lockPath = $root . '/.rte-upload.lock';
    $gate = @fopen($lockPath, 'x+b');
    if ($gate === false) throw new RuntimeException('Storage busy or unavailable');
    try {
        $entries = 0;
        $used = rte_storage_usage($root, 0, $entries);
        if ($length > $quotaBytes || $used > $quotaBytes - $length)
            throw new RuntimeException('Image storage quota exceeded');
        $name = bin2hex(random_bytes(16)) . '.png';
        $path = $root . '/' . $name;
        $output = @fopen($path, 'xb');
        if ($output === false) throw new RuntimeException('Cannot create image');
        try {
            $written = 0;
            while ($written < $length) {
                $count = fwrite($output, substr($bytes, $written));
                if ($count === false || $count === 0) throw new RuntimeException('Cannot save image');
                $written += $count;
            }
            if (!fflush($output)) throw new RuntimeException('Cannot flush image');
        } catch (Exception $error) {
            fclose($output);
            unlink($path);
            throw $error;
        }
        fclose($output);
        return $name;
    } finally {
        fclose($gate);
        unlink($lockPath);
    }
}
