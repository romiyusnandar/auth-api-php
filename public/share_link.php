<?php

declare(strict_types=1);

require __DIR__ . '/../config/bootstrap.php';

use App\Auth;
use App\Csrf;
use App\FileRepository;
use App\ShareLink;

$userId = Auth::requireLogin();

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !Csrf::verify($_POST['csrf_token'] ?? null)) {
    header('Location: /dashboard.php?error=' . urlencode('Sesi tidak valid.'));
    exit;
}

$fileId = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
$file = $fileId ? FileRepository::findOwnedByUser($fileId, $userId) : null;

if ($file === null) {
    header('Location: /dashboard.php?error=' . urlencode('File not found.'));
    exit;
}

$token = ShareLink::issue((int) $file['id'], $userId);

$title = 'Share Link';
require __DIR__ . '/../views/partials/header.php';
?>

<h1>Share Link</h1>
<p>Link ini berlaku 1 jam dan tidak memerlukan login:</p>
<p><code><?= htmlspecialchars('/share.php?token=' . $token, ENT_QUOTES, 'UTF-8') ?></code></p>
<p><a href="/dashboard.php">Kembali ke dashboard</a></p>

<?php require __DIR__ . '/../views/partials/footer.php'; ?>
