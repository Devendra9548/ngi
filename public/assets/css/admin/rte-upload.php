<?php
// Upload handler for images inserted into RichTextEditor (see rte-upload.js).
//
// The client posts the file as multipart field "fileforphp" and expects plain text back:
//     READY:<url>      HTTP 200 - the URL to insert into the document
//     ERROR:<message>  HTTP 500 - shown to the user
//
// Only real images are accepted, and each one is saved under a server-generated name with
// the extension that matches its actual content. The uploaded file name and the browser's
// MIME type are never trusted: a script renamed to .png is rejected by getimagesize().
// A real application should also check who is uploading.

header("Content-Type: text/plain; charset=utf-8");
require_once __DIR__ . '/storage-policy.php';
try { rte_storage_demand('upload'); }
catch (RuntimeException $error) {
    http_response_code(403);
    echo 'ERROR:Storage operation denied';
    exit;
}

$maxBytes = 4000000;
$allowed = array(
    IMAGETYPE_JPEG => "jpg",
    IMAGETYPE_PNG => "png",
    IMAGETYPE_GIF => "gif",
);
if (defined("IMAGETYPE_WEBP")) {
    $allowed[IMAGETYPE_WEBP] = "webp";
}

function upload_error($message)
{
    http_response_code(500);
    echo "ERROR:" . $message;
    exit;
}

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    upload_error("POST an image as field fileforphp");
}
if (!isset($_FILES["fileforphp"]) || !is_array($_FILES["fileforphp"])) {
    upload_error("no file received");
}
$file = $_FILES["fileforphp"];
// Accept one upload only. Reject nested multipart fields before calling PHP file APIs.
if (!isset($file["error"], $file["tmp_name"], $file["name"], $file["size"]) ||
    !is_int($file["error"]) || !is_string($file["tmp_name"]) ||
    !is_string($file["name"]) || !is_int($file["size"]) || $file["size"] < 0) {
    upload_error("no file received");
}
if ($file["error"] !== UPLOAD_ERR_OK) {
    if ($file["error"] === UPLOAD_ERR_INI_SIZE || $file["error"] === UPLOAD_ERR_FORM_SIZE) {
        upload_error("file too big");
    }
    upload_error("no file received");
}

if (!is_uploaded_file($file["tmp_name"])) {
    upload_error("no file received");
}
if ($file["size"] > $maxBytes) {
    upload_error("file too big");
}

$info = @getimagesize($file["tmp_name"]);
if ($info === false || !isset($allowed[$info[2]])) {
    upload_error("only JPEG, PNG, GIF or WebP images can be uploaded");
}

$folderName = "imageuploads";
$folder = __DIR__ . DIRECTORY_SEPARATOR . $folderName;
if (!is_dir($folder) && !mkdir($folder, 0777, true)) {
    upload_error("the server cannot create the $folderName folder");
}

$newName = date("YmdHis") . "-" . bin2hex(openssl_random_pseudo_bytes(8)) . "." . $allowed[$info[2]];
if (!move_uploaded_file($file["tmp_name"], $folder . DIRECTORY_SEPARATOR . $newName)) {
    upload_error("the server cannot write to the $folderName folder");
}

echo "READY:$folderName/$newName";
