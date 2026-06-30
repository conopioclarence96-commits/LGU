<?php

declare(strict_types=1);

namespace App;

use PDO;

/**
 * Authentication helper: login, logout and session-state checks.
 * Backed by the `users` table.
 */
final class Auth
{
    /** Start a session exactly once. */
    public static function boot(): void
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
    }

    /**
     * Attempt to log a user in. Returns true on success.
     */
    public static function attempt(string $username, string $password): bool
    {
        self::boot();

        $stmt = Database::connection()->prepare(
            'SELECT id, username, password_hash, full_name, role
             FROM users WHERE username = :u LIMIT 1'
        );
        $stmt->execute([':u' => $username]);
        $user = $stmt->fetch();

        if (!$user || !password_verify($password, $user['password_hash'])) {
            return false;
        }

        $_SESSION['user'] = [
            'id'        => (int) $user['id'],
            'username'  => $user['username'],
            'full_name' => $user['full_name'],
            'role'      => $user['role'],
        ];

        return true;
    }

    public static function check(): bool
    {
        self::boot();
        return isset($_SESSION['user']);
    }

    /** @return array<string,mixed>|null */
    public static function user(): ?array
    {
        self::boot();
        return $_SESSION['user'] ?? null;
    }

    public static function logout(): void
    {
        self::boot();
        $_SESSION = [];
        session_destroy();
    }

    /**
     * Redirect to the login page when not authenticated. Call this at
     * the top of every protected page.
     */
    public static function requireLogin(): void
    {
        if (!self::check()) {
            header('Location: /login.php');
            exit;
        }
    }
}
