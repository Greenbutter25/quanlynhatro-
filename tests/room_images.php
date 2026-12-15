<?php
// Run: C:\xampp\php\php.exe tests\room_images.php
require_once __DIR__ . '/../config/database.php';

$db = Database::getInstance()->getConnection();
$root = dirname(__DIR__);
$errors = [];
$rooms = $db->query('SELECT room_name, image FROM rooms')->fetchAll();
foreach ($rooms as $room) {
    $path = $room['image'];
    if (!preg_match('~^assets/images/rooms/[a-z0-9-]+\.jpg$~', $path)) {
        $errors[] = $room['room_name'] . ': image is not a local room photo: ' . $path;
        continue;
    }
    $file = $root . '/' . $path;
    if (!is_file($file) || !in_array(@exif_imagetype($file), [IMAGETYPE_JPEG], true)) {
        $errors[] = $room['room_name'] . ': missing or invalid JPEG: ' . $path;
    }
}
if (count($rooms) !== 40) {
    $errors[] = 'Expected 40 sample rooms, got ' . count($rooms);
}
$rendered = @file_get_contents('http://localhost/quanlynhatro/index.php?page=home');
if ($rendered === false) {
    $errors[] = 'Cannot load public landing page';
} elseif (str_contains($rendered, 'images.unsplash.com')) {
    $errors[] = 'Landing page still references remote Unsplash images';
}
foreach ($errors as $error) {
    fwrite(STDERR, $error . PHP_EOL);
}
if ($errors) {
    exit(1);
}
echo 'Room images: 40 local JPEGs, public page has no remote Unsplash URLs.' . PHP_EOL;
