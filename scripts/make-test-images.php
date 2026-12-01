<?php

if (! function_exists('imagecreatetruecolor')) {
    throw new RuntimeException(
        'Enable extension=gd in C:\xampp\php\php.ini to run image tests.'
    );
}

$directory = dirname(__DIR__).'/tests/fixtures';

if (! is_dir($directory)) {
    mkdir($directory, 0777, true);
}

foreach ([
    ['photo.png', 640, 400, 90, 180, 220],
    ['replacement.png', 320, 240, 240, 140, 90],
] as [$name, $width, $height, $red, $green, $blue]) {
    $path = $directory.'/'.$name;

    if (is_file($path)) {
        continue;
    }

    $image = imagecreatetruecolor($width, $height);
    $colour = imagecolorallocate($image, $red, $green, $blue);

    imagefill($image, 0, 0, $colour);
    imagepng($image, $path);
}