<?php

declare(strict_types=1);

require __DIR__ . '/../config/config.php';

$pdo = new PDO('sqlite:' . DB_PATH);
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

$schema = file_get_contents(__DIR__ . '/schema.sql');
$pdo->exec($schema);

echo "Migration complete. Database created at " . DB_PATH . PHP_EOL;
