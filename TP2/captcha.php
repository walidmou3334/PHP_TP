<?php

session_start();

$characters = 'ABCDEFGHJKLMNPQRSTUVWXYZabcdefghjkmnpqrstuvwxyz23456789';

$code = '';

for ($i = 0; $i < 6; $i++) {
    $code .= $characters[random_int(
        0,
        strlen($characters) - 1
    )];
}

$_SESSION['captcha'] = $code;

$_SESSION['captcha_time'] = time();

$width = 280;
$height = 90;

$image = imagecreatetruecolor($width, $height);

$background = imagecolorallocate($image, 255, 240, 242);
$red = imagecolorallocate($image, 181, 18, 43);
$black = imagecolorallocate($image, 30, 41, 59);
$gray = imagecolorallocate($image, 180, 180, 180);

imagefill($image, 0, 0, $background);

for ($i = 0; $i < 12; $i++) {

    imageline(
        $image,
        random_int(0, $width - 1),
        random_int(0, $height - 1),
        random_int(0, $width - 1),
        random_int(0, $height - 1),
        $gray
    );
}

for ($i = 0; $i < 600; $i++) {

    imagesetpixel(
        $image,
        random_int(0, $width - 1),
        random_int(0, $height - 1),
        $gray
    );
}

for ($i = 0; $i < strlen($code); $i++) {

    $x = 25 + ($i * 42);
    $y = random_int(20, 40);

    $color = $i % 2 === 0 ? $red : $black;

    imagestring(
        $image,
        5,
        $x,
        $y,
        $code[$i],
        $color
    );
}

$imageFinal = imagescale($image, 420, 135, IMG_NEAREST_NEIGHBOUR);

header('Cache-Control: no-store, no-cache, must-revalidate');
header('Pragma: no-cache');

header('Content-Type: image/png');

imagepng($imageFinal);

imagedestroy($image);
imagedestroy($imageFinal);