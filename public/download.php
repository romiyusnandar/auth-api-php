<?php

declare(strict_types=1);

require __DIR__ . '/../config/bootstrap.php';

use App\Auth;
use App\FileRepository;
use App\FileStorage;

$userId = Auth::requireLogin();

$fileId = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if (!$fileId) {
    http_response_code(400);
    exit('Invalid file id.');
}

// Ownership is enforced in the query itself: a file belonging to another
// user simply will not be found, regardless of the id supplied.
$file = FileRepository::findOwnedByUser($fileId, $userId);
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
