<?php

declare(strict_types=1);

require __DIR__ . '/config.php';
require __DIR__ . '/../vendor/autoload.php';

ini_set('session.cookie_httponly', '1');
ini_set('session.use_strict_mode', '1');

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
