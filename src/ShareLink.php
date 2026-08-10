<?php

declare(strict_types=1);

namespace App;

use Firebase\JWT\JWT;

final class ShareLink
{
    private const TTL_SECONDS = 3600;

    public static function issue(int $fileId, int $ownerId): string
    {
        $payload = [
            'file_id' => $fileId,
            'owner_id' => $ownerId,
            'exp' => time() + self::TTL_SECONDS,
        ];

        return JWT::encode($payload, self::secret());
    }

    public static function resolve(string $token): ?array
    {
        try {
            $decoded = JWT::decode($token, self::secret(), ['HS256']);
        } catch (\Exception $e) {
            return null;
        }

        return [
            'file_id' => (int) $decoded->file_id,
            'owner_id' => (int) $decoded->owner_id,
        ];
    }

    private static function secret(): string
    {
        $keyFile = BASE_PATH . '/storage/share_link.key';

        if (!is_file($keyFile)) {
            file_put_contents($keyFile, bin2hex(random_bytes(32)));
            chmod($keyFile, 0600);
        }

        return trim((string) file_get_contents($keyFile));
    }
}
