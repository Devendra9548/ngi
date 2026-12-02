<?php
// Server-owned settings, never request parameters. Requires the PHP GD extension.
function rte_process_image($bytes, $mode = 'resize', $maxWidth = 1920, $maxHeight = 1080)
{
    if (!in_array($mode, array('allow', 'deny', 'resize'), true) || $maxWidth < 1 || $maxHeight < 1) {
        throw new RuntimeException('Invalid image policy');
    }
    if (!function_exists('imagecreatefromstring')) throw new RuntimeException('PHP GD is required');
    if (strlen($bytes) === 0 || strlen($bytes) > 4000000) throw new RuntimeException('Image exceeds byte limit');
    $info = @getimagesizefromstring($bytes);
    if (!$info || !in_array($info[2], array(IMAGETYPE_JPEG, IMAGETYPE_PNG), true)) {
        throw new RuntimeException('Only JPEG and PNG supported by this processing example');
    }
    if ((float)$info[0] * $info[1] > 16000000) throw new RuntimeException('Image exceeds pixel limit');
    $orientation = 1;
    if ($info[2] === IMAGETYPE_JPEG) {
        if (!function_exists('exif_read_data')) throw new RuntimeException('PHP EXIF is required for JPEG orientation');
        $stream = fopen('php://temp', 'w+b');
        if (!$stream) throw new RuntimeException('Cannot read image metadata');
        try {
            if (fwrite($stream, $bytes) !== strlen($bytes)) throw new RuntimeException('Cannot read image metadata');
            rewind($stream);
            $exif = @exif_read_data($stream, 'IFD0', true, false);
            if (isset($exif['IFD0']['Orientation'])) $orientation = (int)$exif['IFD0']['Orientation'];
        } finally { fclose($stream); }
    }
    $swapped = $orientation >= 5 && $orientation <= 8;
    $sourceWidth = $swapped ? $info[1] : $info[0];
    $sourceHeight = $swapped ? $info[0] : $info[1];
    $large = $sourceWidth > $maxWidth || $sourceHeight > $maxHeight;
    if ($large && $mode === 'deny') throw new RuntimeException('Image exceeds dimension limit');
    $image = @imagecreatefromstring($bytes);
    if (!$image) throw new RuntimeException('Invalid image data');
    // GD does not apply EXIF automatically. Rotate/reflect before re-encoding.
    $angle = 0;
    if ($orientation === 3) $angle = 180;
    if ($orientation === 5 || $orientation === 6) $angle = -90;
    if ($orientation === 7 || $orientation === 8) $angle = 90;
    if ($angle !== 0) {
        $oriented = imagerotate($image, $angle, 0);
        imagedestroy($image);
        if (!$oriented) throw new RuntimeException('Cannot orient image');
        $image = $oriented;
    }
    if ($orientation === 2 || $orientation === 5 || $orientation === 7) imageflip($image, IMG_FLIP_HORIZONTAL);
    if ($orientation === 4) imageflip($image, IMG_FLIP_VERTICAL);
    if ($large && $mode === 'resize') {
        $ratio = min($maxWidth / $sourceWidth, $maxHeight / $sourceHeight);
        $width = max(1, (int)floor($sourceWidth * $ratio));
        $height = max(1, (int)floor($sourceHeight * $ratio));
        $resized = imagecreatetruecolor($width, $height);
        imagealphablending($resized, false);
        imagesavealpha($resized, true);
        imagecopyresampled($resized, $image, 0, 0, 0, 0, $width, $height, $sourceWidth, $sourceHeight);
        imagedestroy($image);
        $image = $resized;
    }
    imagesavealpha($image, true);
    ob_start();
    $ok = imagepng($image);
    $output = ob_get_clean();
    imagedestroy($image);
    if (!$ok || strlen($output) > 4000000) throw new RuntimeException('Processed image exceeds byte limit');
    return $output;
}
