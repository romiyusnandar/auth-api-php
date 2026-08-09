<?php

declare(strict_types=1);

namespace App;

final class UserRepository
{
    public static function findById(int $id): ?array
    {
        $db = Database::connection();
        $stmt = $db->prepare('SELECT id, username, email, bio, created_at FROM users WHERE id = :id');
        $stmt->execute(['id' => $id]);
        $user = $stmt->fetch();

        return $user ?: null;
    }

    public static function updateBio(int $id, string $bio): void
    {
        $db = Database::connection();
        $stmt = $db->prepare('UPDATE users SET bio = :bio WHERE id = :id');
        $stmt->execute(['bio' => $bio, 'id' => $id]);
    }
}
