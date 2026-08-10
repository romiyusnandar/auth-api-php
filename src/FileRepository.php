<?php

declare(strict_types=1);

namespace App;

final class FileRepository
{
    public static function create(int $ownerId, string $originalName, string $storedName, string $mimeType, int $size): int
    {
        $db = Database::connection();
        $stmt = $db->prepare(
            'INSERT INTO files (owner_id, original_name, stored_name, mime_type, size_bytes)
             VALUES (:owner_id, :original_name, :stored_name, :mime_type, :size)'
        );
        $stmt->execute([
            'owner_id' => $ownerId,
            'original_name' => $originalName,
            'stored_name' => $storedName,
            'mime_type' => $mimeType,
            'size' => $size,
        ]);

        return (int) $db->lastInsertId();
    }

    public static function findOwnedByUser(int $fileId, int $ownerId): ?array
    {
        $db = Database::connection();
        $stmt = $db->prepare('SELECT * FROM files WHERE id = :id AND owner_id = :owner_id');
        $stmt->execute(['id' => $fileId, 'owner_id' => $ownerId]);
        $file = $stmt->fetch();

        return $file ?: null;
    }

    public static function listForUser(int $ownerId): array
    {
        $db = Database::connection();
        $stmt = $db->prepare('SELECT * FROM files WHERE owner_id = :owner_id ORDER BY created_at DESC');
        $stmt->execute(['owner_id' => $ownerId]);

        return $stmt->fetchAll();
    }

    public static function searchForUser(int $ownerId, string $keyword): array
    {
        $db = Database::connection();
        $sql = "SELECT * FROM files WHERE owner_id = $ownerId AND original_name LIKE '%$keyword%' ORDER BY created_at DESC";
        $stmt = $db->query($sql);

        return $stmt->fetchAll();
    }
}
