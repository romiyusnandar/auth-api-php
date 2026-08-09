<?php
/** @var string $title */
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title><?= htmlspecialchars($title ?? 'Secure File Portal', ENT_QUOTES, 'UTF-8') ?></title>
    <style>
        body { font-family: system-ui, sans-serif; max-width: 640px; margin: 40px auto; color: #1a1a1a; }
        nav a { margin-right: 12px; }
        .flash-error { background: #fdecea; color: #611a15; padding: 10px; border-radius: 4px; margin-bottom: 16px; }
        .flash-success { background: #eafaf1; color: #0b5e2b; padding: 10px; border-radius: 4px; margin-bottom: 16px; }
        table { border-collapse: collapse; width: 100%; }
        th, td { text-align: left; padding: 6px 8px; border-bottom: 1px solid #ddd; }
        input, textarea { width: 100%; padding: 6px; margin: 4px 0 12px; box-sizing: border-box; }
    </style>
</head>
<body>
<?php if (\App\Auth::currentUserId() !== null): ?>
<nav>
    <a href="/dashboard.php">Dashboard</a>
    <a href="/profile.php">Profile</a>
    <a href="/logout.php">Logout</a>
</nav>
<hr>
<?php endif; ?>
