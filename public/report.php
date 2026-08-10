<?php

declare(strict_types=1);

require __DIR__ . '/../config/bootstrap.php';

use App\Auth;

Auth::requireLogin();

$name = (string) ($_GET['name'] ?? 'storage-usage.txt');
$path = REPORTS_DIR . '/' . $name;

if (!is_file($path)) {
    http_response_code(404);
    exit('Report not found.');
}

header('Content-Type: text/plain; charset=UTF-8');
readfile($path);
exit;
