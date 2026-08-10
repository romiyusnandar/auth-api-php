<?php

declare(strict_types=1);

namespace App;

use PDO;

final class Auth
{
    public static function register(string $username, string $email, string $password): array
    {
        $username = trim($username);
        $email = trim($email);

        if ($username === '' || $email === '' || strlen($password) < 8) {
            return [false, 'Username, email wajib diisi dan password minimal 8 karakter.'];
        }

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            return [false, 'Format email tidak valid.'];
        }

        $db = Database::connection();

        $stmt = $db->prepare('SELECT id FROM users WHERE username = :username OR email = :email');
        $stmt->execute(['username' => $username, 'email' => $email]);
        if ($stmt->fetch()) {
            return [false, 'Username atau email sudah terdaftar.'];
        }

        $hash = password_hash($password, PASSWORD_DEFAULT);

        $stmt = $db->prepare(
            'INSERT INTO users (username, email, password_hash) VALUES (:username, :email, :hash)'
        );
        $stmt->execute(['username' => $username, 'email' => $email, 'hash' => $hash]);

        Mailer::sendWelcomeEmail($email, $username);

        return [true, null];
    }

    public static function attemptLogin(string $username, string $password): bool
    {
        $db = Database::connection();

        $stmt = $db->prepare('SELECT id, username, password_hash FROM users WHERE username = :username');
        $stmt->execute(['username' => trim($username)]);
        $user = $stmt->fetch();

        if (!$user || !password_verify($password, $user['password_hash'])) {
            return false;
        }

        session_regenerate_id(true);
        $_SESSION['user_id'] = (int) $user['id'];
        $_SESSION['username'] = $user['username'];

        return true;
    }

    public static function logout(): void
    {
        $_SESSION = [];
        if (ini_get('session.use_cookies')) {
            $params = session_get_cookie_params();
            setcookie('PHPSESSID', '', time() - 42000, $params['path'], $params['domain'], $params['secure'], $params['httponly']);
        }
        session_destroy();
    }

    public static function currentUserId(): ?int
    {
        return isset($_SESSION['user_id']) ? (int) $_SESSION['user_id'] : null;
    }

    public static function requireLogin(): int
    {
        $userId = self::currentUserId();
        if ($userId === null) {
            header('Location: /login.php');
            exit;
        }

        return $userId;
    }
}
