<?php
// Demo capabilities, NOT authentication. Authorize the host application's user first.
if (!defined('RTE_STORAGE_ALLOW_UPLOAD')) define('RTE_STORAGE_ALLOW_UPLOAD', true);
function rte_storage_demand($operation, $allowUpload = null)
{
    if ($allowUpload === null) $allowUpload = RTE_STORAGE_ALLOW_UPLOAD;
    if ($operation === 'read' || $operation === 'list') return;
    if ($operation === 'upload' && $allowUpload === true) return;
    throw new RuntimeException('Storage operation denied');
}
// Virtual paths only; disk resolution and symlink containment are separate responsibilities.
function rte_storage_name($name)
{
    if (!is_string($name) || strlen($name) > 80 ||
        !preg_match('/\\A[A-Za-z0-9][A-Za-z0-9._ -]*\\z/', $name) ||
        preg_match('/[. ]\\z/', $name) ||
        preg_match('/\\A(CON|PRN|AUX|NUL|COM[1-9]|LPT[1-9])(?:\\.|\\z)/i', $name)) {
        throw new RuntimeException('Invalid storage name');
    }
    return $name;
}
function rte_storage_folder($folder)
{
    if (!is_string($folder) || strlen($folder) > 240) throw new RuntimeException('Invalid folder');
    if ($folder === '') return $folder;
    foreach (explode('/', $folder) as $segment) rte_storage_name($segment);
    return $folder;
}
