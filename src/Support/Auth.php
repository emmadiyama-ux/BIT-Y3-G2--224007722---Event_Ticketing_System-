<?php
declare(strict_types=1);

namespace App\Support;

final class Auth
{
    public static function start(): void
    {
        if (session_status() !== PHP_SESSION_ACTIVE) {
            ini_set('session.use_strict_mode', '1');
            ini_set('session.use_only_cookies', '1');
            session_set_cookie_params([
                'httponly' => true,
                'samesite' => 'Lax',
                'secure' => (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off'),
            ]);
            session_start();
        }
    }

    public static function check(): bool
    {
        return isset($_SESSION['user']);
    }

    public static function refresh(): void
    {
        if (!self::check()) {
            return;
        }

        $user = (new \App\Models\UserModel())->find(self::id());
        if ($user === null) {
            self::logout();
            return;
        }

        $_SESSION['user'] = $user;
    }

    public static function user(): ?array
    {
        return $_SESSION['user'] ?? null;
    }

    public static function id(): ?int
    {
        return self::check() ? (int) $_SESSION['user']['user_id'] : null;
    }

    public static function role(): ?string
    {
        return self::check() ? (string) $_SESSION['user']['role'] : null;
    }

    public static function login(array $user): void
    {
        session_regenerate_id(true);
        unset($_SESSION['csrf_token']);
        $_SESSION['user'] = [
            'user_id' => (int) $user['user_id'],
            'username' => $user['username'],
            'email' => $user['email'],
            'role' => $user['role'],
            'is_verified' => (bool) ($user['is_verified'] ?? false),
        ];
    }

    public static function logout(): void
    {
        $_SESSION = [];
        if (ini_get('session.use_cookies')) {
            $params = session_get_cookie_params();
            setcookie(session_name(), '', time() - 42000, $params['path'], $params['domain'], $params['secure'], $params['httponly']);
        }
        session_destroy();
    }

    public static function requireLogin(): void
    {
        if (!self::check()) {
            self::flash('error', 'Please log in to continue.');
            header('Location: ' . Url::route('login'));
            exit;
        }
    }

    public static function requireRole(string $role): void
    {
        self::requireLogin();
        if (self::role() !== $role) {
            http_response_code(403);
            View::render('errors/403');
            exit;
        }
    }

    public static function flash(string $key, ?string $message = null): ?string
    {
        if ($message !== null) {
            $_SESSION['flash'][$key] = $message;
            return null;
        }
        $value = $_SESSION['flash'][$key] ?? null;
        unset($_SESSION['flash'][$key]);
        return is_string($value) ? $value : null;
    }
}
