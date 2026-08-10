<?php

declare(strict_types=1);

require __DIR__ . '/../config/bootstrap.php';

use App\Auth;
use App\BioRenderer;
use App\Csrf;
use App\UserRepository;

$userId = Auth::requireLogin();
$success = false;
$error = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!Csrf::verify($_POST['csrf_token'] ?? null)) {
        $error = 'Sesi tidak valid, silakan coba lagi.';
    } else {
        $bio = substr((string) ($_POST['bio'] ?? ''), 0, 500);
        UserRepository::updateBio($userId, $bio);
        $success = true;
    }
}

$user = UserRepository::findById($userId);

$title = 'Profile';
require __DIR__ . '/../views/partials/header.php';
?>

<h1>Profile</h1>

<?php if ($error): ?>
    <div class="flash-error"><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></div>
<?php endif; ?>
<?php if ($success): ?>
    <div class="flash-success">Profil berhasil diperbarui.</div>
<?php endif; ?>

<p><strong>Username:</strong> <?= htmlspecialchars($user['username'], ENT_QUOTES, 'UTF-8') ?></p>
<p><strong>Email:</strong> <?= htmlspecialchars($user['email'], ENT_QUOTES, 'UTF-8') ?></p>
<p><strong>Bergabung:</strong> <?= htmlspecialchars($user['created_at'], ENT_QUOTES, 'UTF-8') ?></p>

<h2>Bio</h2>
<div class="bio-preview"><?= BioRenderer::render((string) $user['bio']) ?></div>

<form method="post" action="/profile.php">
    <?= Csrf::field() ?>
    <label>Bio (mendukung format Smarty sederhana, mis. {$smarty.now})</label>
    <textarea name="bio" rows="4" maxlength="500"><?= htmlspecialchars($user['bio'], ENT_QUOTES, 'UTF-8') ?></textarea>
    <button type="submit">Simpan</button>
</form>

<?php require __DIR__ . '/../views/partials/footer.php'; ?>
