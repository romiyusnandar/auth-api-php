<?php

declare(strict_types=1);

require __DIR__ . '/../config/bootstrap.php';

use App\Auth;
use App\Csrf;

$error = null;
$success = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!Csrf::verify($_POST['csrf_token'] ?? null)) {
        $error = 'Sesi tidak valid, silakan coba lagi.';
    } else {
        [$ok, $message] = Auth::register(
            (string) ($_POST['username'] ?? ''),
            (string) ($_POST['email'] ?? ''),
            (string) ($_POST['password'] ?? '')
        );

        if ($ok) {
            $success = true;
        } else {
            $error = $message;
        }
    }
}

$title = 'Register';
require __DIR__ . '/../views/partials/header.php';
?>

<h1>Register</h1>

<?php if ($error): ?>
    <div class="flash-error"><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></div>
<?php endif; ?>

<?php if ($success): ?>
    <div class="flash-success">Registrasi berhasil. <a href="/login.php">Silakan login.</a></div>
<?php else: ?>
    <form method="post" action="/register.php">
        <?= Csrf::field() ?>
        <label>Username</label>
        <input type="text" name="username" required maxlength="50">
        <label>Email</label>
        <input type="email" name="email" required maxlength="255">
        <label>Password (min. 8 karakter)</label>
        <input type="password" name="password" required minlength="8">
        <button type="submit">Register</button>
    </form>
    <p>Sudah punya akun? <a href="/login.php">Login</a></p>
<?php endif; ?>

<?php require __DIR__ . '/../views/partials/footer.php'; ?>
