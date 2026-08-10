<?php

declare(strict_types=1);

require __DIR__ . '/../config/bootstrap.php';

use App\Auth;
use App\Csrf;
use App\FileRepository;

$userId = Auth::requireLogin();
$files = FileRepository::listForUser($userId);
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
                <td>
                    <a href="/download.php?id=<?= (int) $file['id'] ?>">Download</a>
                    <form method="post" action="/share_link.php" style="display:inline">
                        <?= Csrf::field() ?>
                        <input type="hidden" name="id" value="<?= (int) $file['id'] ?>">
                        <button type="submit">Bagikan</button>
                    </form>
                </td>
            </tr>
        <?php endforeach; ?>
    </table>
<?php endif; ?>

<?php require __DIR__ . '/../views/partials/footer.php'; ?>
