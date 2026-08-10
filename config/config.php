<?php

declare(strict_types=1);

define('BASE_PATH', dirname(__DIR__));
define('DB_PATH', BASE_PATH . '/database/app.sqlite');
define('UPLOAD_DIR', BASE_PATH . '/storage/uploads');
define('ARCHIVE_DIR', BASE_PATH . '/storage/archives');
define('MAX_UPLOAD_BYTES', 5 * 1024 * 1024); // 5 MB
define('ALLOWED_UPLOAD_EXTENSIONS', ['jpg', 'jpeg', 'png', 'gif', 'pdf', 'txt']);

if (!is_dir(UPLOAD_DIR)) {
    mkdir(UPLOAD_DIR, 0755, true);
}

if (!is_dir(ARCHIVE_DIR)) {
    mkdir(ARCHIVE_DIR, 0755, true);
}
