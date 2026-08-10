<?php

declare(strict_types=1);

require __DIR__ . '/../config/bootstrap.php';

use App\FileRepository;
use App\FileStorage;
use App\ShareLink;

$token = (string) ($_GET['token'] ?? '');
$claims = $token !== '' ? ShareLink::resolve($token) : null;

if ($claims === null) {
    http_response_code(403);
    exit('Invalid or expired share link.');
}

$file = FileRepository::findOwnedByUser($claims['file_id'], $claims['owner_id']);
if ($file === null) {
    http_response_code(404);
    exit('File not found.');
}

$path = FileStorage::pathFor($file['stored_name']);
if (!is_file($path)) {
    http_response_code(404);
    exit('File not found.');
}

$downloadName = preg_replace('/[^A-Za-z0-9._-]/', '_', $file['original_name']);

header('Content-Type: ' . $file['mime_type']);
header('Content-Length: ' . (string) filesize($path));
header('Content-Disposition: attachment; filename="' . $downloadName . '"');
header('X-Content-Type-Options: nosniff');
readfile($path);
exit;
