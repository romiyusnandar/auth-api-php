<?php

declare(strict_types=1);

require __DIR__ . '/../config/bootstrap.php';

use App\Auth;
use App\Csrf;
use App\FileRepository;

$userId = Auth::requireLogin();
$keyword = trim((string) ($_GET['q'] ?? ''));
$files = $keyword !== ''
    ? FileRepository::searchForUser($userId, $keyword)
    : FileRepository::listForUser($userId);
$error = $_GET['error'] ?? null;

$title = 'Dashboard';
require __DIR__ . '/../views/partials/header.php';
?>

<h1>Dashboard</h1>

<?php if ($error): ?>
    <div class="flash-error"><?= htmlspecialchars((string) $error, ENT_QUOTES, 'UTF-8') ?></div>
<?php endif; ?>

<h2>Unggah file baru</h2>
<form method="post" action="/upload.php" enctype="multipart/form-data">
    <?= Csrf::field() ?>
    <input type="file" name="document" required>
    <button type="submit">Upload</button>
</form>
<p><small>Ekstensi diizinkan: jpg, jpeg, png, gif, pdf, txt. Maks 5 MB.</small></p>

<h2>File saya</h2>
<form method="get" action="/dashboard.php">
    <input type="text" name="q" placeholder="Cari nama file..." value="<?= htmlspecialchars($keyword, ENT_QUOTES, 'UTF-8') ?>">
    <button type="submit">Cari</button>
</form>
<?php if (empty($files)): ?>
    <p>Belum ada file.</p>
<?php else: ?>
    <table>
        <tr><th>Nama</th><th>Ukuran</th><th>Diunggah</th><th></th></tr>
        <?php foreach ($files as $file): ?>
            <tr>
                <td><?= htmlspecialchars($file['original_name'], ENT_QUOTES, 'UTF-8') ?></td>
                <td><?= number_format($file['size_bytes'] / 1024, 1) ?> KB</td>
                <td><?= htmlspecialchars($file['created_at'], ENT_QUOTES, 'UTF-8') ?></td>
                <td><a href="/download.php?id=<?= (int) $file['id'] ?>">Download</a></td>
            </tr>
        <?php endforeach; ?>
    </table>
<?php endif; ?>

<?php require __DIR__ . '/../views/partials/footer.php'; ?>
