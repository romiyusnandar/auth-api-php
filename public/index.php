<?php

declare(strict_types=1);

require __DIR__ . '/../config/bootstrap.php';

use App\Auth;

header('Location: ' . (Auth::currentUserId() !== null ? '/dashboard.php' : '/login.php'));
exit;
