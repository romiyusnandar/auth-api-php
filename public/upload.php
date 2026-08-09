<?php

declare(strict_types=1);

require __DIR__ . '/../config/bootstrap.php';

use App\Auth;
use App\Csrf;
use App\FileStorage;

$userId = Auth::requireLogin();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: /dashboard.php');
    exit;
}

if (!Csrf::verify($_POST['csrf_token'] ?? null)) {
    header('Location: /dashboard.php?error=' . urlencode('Sesi tidak valid.'));
    exit;
}

if (!isset($_FILES['document'])) {
    header('Location: /dashboard.php?error=' . urlencode('Tidak ada file yang diunggah.'));
    exit;
}

[$ok, , $message] = FileStorage::handleUpload($_FILES['document'], $userId);

if (!$ok) {
    header('Location: /dashboard.php?error=' . urlencode((string) $message));
    exit;
}

header('Location: /dashboard.php');
exit;
