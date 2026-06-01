<?php
// ============================================================
// app/core/Session.php
// Secure session management wrapper
// ============================================================

class Session
{
    private static bool $started = false;

    // ── Start session with secure settings ───────────────────
    public static function start(): void
    {
        if (self::$started || session_status() === PHP_SESSION_ACTIVE) {
            return;
        }

        session_name(SESSION_NAME);

        session_set_cookie_params([
            'lifetime' => SESSION_LIFETIME,
            'path'     => '/',
            'domain'   => '',
            'secure'   => isset($_SERVER['HTTPS']),   // true on HTTPS
            'httponly' => true,                        // block JS access
            'samesite' => 'Lax',
        ]);

        session_start();
        self::$started = true;

        // Regenerate session ID periodically to prevent fixation
        if (!self::has('_last_regenerated')) {
            session_regenerate_id(true);
            self::set('_last_regenerated', time());
        } elseif (time() - self::get('_last_regenerated') > 1800) {
            session_regenerate_id(true);
            self::set('_last_regenerated', time());
        }
    }

    // ── Set a session value ───────────────────────────────────
    public static function set(string $key, mixed $value): void
    {
        $_SESSION[$key] = $value;
    }

    // ── Get a session value ───────────────────────────────────
    public static function get(string $key, mixed $default = null): mixed
    {
        return $_SESSION[$key] ?? $default;
    }

    // ── Check if key exists ───────────────────────────────────
    public static function has(string $key): bool
    {
        return isset($_SESSION[$key]);
    }

    // ── Remove a key ─────────────────────────────────────────
    public static function remove(string $key): void
    {
        unset($_SESSION[$key]);
    }

    // ── Flash messages (one-time read) ────────────────────────
    public static function flash(string $key, string $message): void
    {
        $_SESSION['_flash'][$key] = $message;
    }

    public static function getFlash(string $key): ?string
    {
        $value = $_SESSION['_flash'][$key] ?? null;
        unset($_SESSION['_flash'][$key]);
        return $value;
    }

    public static function hasFlash(string $key): bool
    {
        return isset($_SESSION['_flash'][$key]);
    }

    // ── Store old form input for re-population after error ────
    public static function flashOld(array $data): void
    {
        $_SESSION['_old'] = $data;
    }

    public static function old(string $key, string $default = ''): string
    {
        $value = $_SESSION['_old'][$key] ?? $default;
        unset($_SESSION['_old'][$key]);
        return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
    }


    // ── Get all old form input at once and clear it ───────────
    public static function getOld(): array
    {
        $data = $_SESSION["_old"] ?? [];
        unset($_SESSION["_old"]);
        return $data;
    }
    // ── CSRF token ────────────────────────────────────────────
    public static function generateCsrf(): string
    {
        if (!self::has('_csrf_token')) {
            self::set('_csrf_token', bin2hex(random_bytes(TOKEN_LENGTH)));
        }
        return self::get('_csrf_token');
    }

    public static function verifyCsrf(string $token): bool
    {
        return hash_equals(self::get('_csrf_token', ''), $token);
    }

    // ── Destroy session completely ────────────────────────────
    public static function destroy(): void
    {
        $_SESSION = [];
        if (ini_get('session.use_cookies')) {
            $params = session_get_cookie_params();
            setcookie(
                session_name(), '', time() - 42000,
                $params['path'], $params['domain'],
                $params['secure'], $params['httponly']
            );
        }
        session_destroy();
        self::$started = false;
    }
}
