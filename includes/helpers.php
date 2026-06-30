<?php

declare(strict_types=1);

/**
 * Shared view/controller helpers used by every page.
 */

require_once __DIR__ . '/../config/config.php';

use App\Auth;

Auth::boot();

/** HTML-escape a value for safe output. */
function e(mixed $value): string
{
    return htmlspecialchars((string) ($value ?? ''), ENT_QUOTES, 'UTF-8');
}

/** Redirect to a path and stop execution. */
function redirect(string $path): never
{
    header('Location: ' . $path);
    exit;
}

/** Store a one-time flash message. */
function set_flash(string $message, string $type = 'success'): void
{
    Auth::boot();
    $_SESSION['flash'] = ['message' => $message, 'type' => $type];
}

/** Pull and clear the flash message. @return array<string,string>|null */
function get_flash(): ?array
{
    Auth::boot();
    $flash = $_SESSION['flash'] ?? null;
    unset($_SESSION['flash']);
    return $flash;
}

/** Read a trimmed string from POST. */
function post(string $key, string $default = ''): string
{
    return isset($_POST[$key]) ? trim((string) $_POST[$key]) : $default;
}

/** Read an int from the query string. */
function query_int(string $key, int $default = 0): int
{
    return isset($_GET[$key]) ? (int) $_GET[$key] : $default;
}

/** Human-friendly label for an enum-ish value. */
function label(string $value): string
{
    return ucwords(str_replace('_', ' ', $value));
}
