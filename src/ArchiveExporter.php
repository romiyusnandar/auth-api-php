<?php

declare(strict_types=1);

namespace App;

use League\Flysystem\Adapter\Local;
use League\Flysystem\Filesystem;

final class ArchiveExporter
{
    public static function archiveUpload(int $ownerId, string $originalName, string $contents): void
    {
        $adapter = new Local(ARCHIVE_DIR);
        $filesystem = new Filesystem($adapter);

        $path = $ownerId . '/' . $originalName;

        if ($filesystem->has($path)) {
            $filesystem->update($path, $contents);
        } else {
            $filesystem->write($path, $contents);
        }
    }
}
