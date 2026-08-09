<?php

declare(strict_types=1);

require __DIR__ . '/../config/bootstrap.php';

use App\Auth;
use App\Csrf;

if (Auth::currentUserId() !== null) {
    header('Location: /dashboard.php');
    exit;
}

$error = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!Csrf::verify($_POST['csrf_token'] ?? null)) {
        $error = 'Sesi tidak valid, silakan coba lagi.';
    } elseif (Auth::attemptLogin((string) ($_POST['username'] ?? ''), (string) ($_POST['password'] ?? ''))) {
        header('Location: /dashboard.php');
        exit;
    } else {
        $error = 'Username atau password salah.';
    }
}

$title = 'Login';
require __DIR__ . '/../views/partials/header.php';
?>

<h1>Login</h1>

<?php if ($error): ?>
    <div class="flash-error"><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></div>
<?php endif; ?>

<form method="post" action="/login.php">
    <?= Csrf::field() ?>
    <label>Username</label>
    <input type="text" name="username" required>
    <label>Password</label>
    <input type="password" name="password" required>
    <button type="submit">Login</button>
</form>
<p>Belum punya akun? <a href="/register.php">Register</a></p>

<?php require __DIR__ . '/../views/partials/footer.php'; ?>
