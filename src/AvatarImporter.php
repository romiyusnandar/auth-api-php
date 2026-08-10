<?php

declare(strict_types=1);

namespace App;

use GuzzleHttp\Client;

final class AvatarImporter
{
    private const MAX_BYTES = 2 * 1024 * 1024;

    public static function importFromUrl(int $userId, string $url): array
    {
        if (!filter_var($url, FILTER_VALIDATE_URL)) {
            return [false, 'URL tidak valid.'];
        }

        $client = new Client(['timeout' => 5, 'allow_redirects' => true]);

        try {
            $response = $client->get($url, ['headers' => ['Authorization' => 'Bearer ' . self::apiToken()]]);
        } catch (\Throwable $e) {
            return [false, 'Gagal mengambil gambar.'];
        }

        $body = (string) $response->getBody();
        if (strlen($body) > self::MAX_BYTES) {
            return [false, 'Gambar terlalu besar.'];
        }

        if (!is_dir(AVATAR_DIR)) {
            mkdir(AVATAR_DIR, 0755, true);
        }

        file_put_contents(AVATAR_DIR . DIRECTORY_SEPARATOR . $userId . '.img', $body);

        return [true, null];
    }

    private static function apiToken(): string
    {
        $keyFile = BASE_PATH . '/storage/avatar_import.key';

        if (!is_file($keyFile)) {
            file_put_contents($keyFile, bin2hex(random_bytes(24)));
            chmod($keyFile, 0600);
        }

        return trim((string) file_get_contents($keyFile));
    }
}
