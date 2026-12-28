<?php
declare(strict_types=1);

function e(mixed $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function ensure_session(): void
{
    if (session_status() === PHP_SESSION_NONE) {
        if (DIRECTORY_SEPARATOR === '\\') {
            $sessionDir = dirname(__DIR__) . DIRECTORY_SEPARATOR . 'database' . DIRECTORY_SEPARATOR . 'sessions';
            if (!is_dir($sessionDir)) {
                @mkdir($sessionDir, 0775, true);
            }
            if (is_dir($sessionDir)) {
                session_save_path($sessionDir);
            }
        }

        session_start([
            'cookie_httponly' => true,
            'cookie_samesite' => 'Lax',
        ]);
    }
}

function csrf_token(): string
{
    ensure_session();
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return (string) $_SESSION['csrf_token'];
}

function verify_csrf(?string $token): bool
{
    ensure_session();
    if (empty($_SESSION['csrf_token']) || $token === null) {
        return false;
    }
    return hash_equals((string) $_SESSION['csrf_token'], $token);
}

function set_flash(string $type, string $message): void
{
    ensure_session();
    $_SESSION['flash'] = [
        'type'    => $type,
        'message' => $message,
    ];
}

function get_flash(): ?array
{
    ensure_session();
    if (!isset($_SESSION['flash'])) {
        return null;
    }
    $flash = $_SESSION['flash'];
    unset($_SESSION['flash']);
    return is_array($flash) ? $flash : null;
}

function build_query_url(array $params = []): string
{
    $filtered = array_filter($params, static fn($v) => $v !== null && $v !== '');
    if (empty($filtered)) {
        return 'index.php';
    }
    return 'index.php?' . http_build_query($filtered);
}

function allowed_genders(): array
{
    return ['Male', 'Female', 'Other'];
}

function allowed_search_fields(): array
{
    return [
        'all'    => 'All fields',
        'roll'   => 'Roll',
        'name'   => 'Name',
        'gender' => 'Gender',
        'age'    => 'Age',
        'city'   => 'City',
    ];
}
