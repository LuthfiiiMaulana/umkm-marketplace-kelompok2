<?php
/**
 * Manajemen session, flash message, dan proteksi role.
 */
class Session
{
    public static function start(): void
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
    }

    public static function set(string $key, $value): void { $_SESSION[$key] = $value; }
    public static function get(string $key, $default = null) { return $_SESSION[$key] ?? $default; }

    public static function login(array $user): void
    {
        session_regenerate_id(true);
        $_SESSION['user'] = [
            'id'    => (int) $user['id'],
            'name'  => $user['name'],
            'email' => $user['email'],
            'role'  => $user['role'],
        ];
    }

    public static function user(): ?array { return $_SESSION['user'] ?? null; }
    public static function isLoggedIn(): bool { return isset($_SESSION['user']); }
    public static function role(): ?string { return $_SESSION['user']['role'] ?? null; }
    public static function userId(): ?int { return $_SESSION['user']['id'] ?? null; }

    public static function destroy(): void
    {
        $_SESSION = [];
        if (ini_get('session.use_cookies')) {
            $p = session_get_cookie_params();
            setcookie(session_name(), '', time() - 42000, $p['path'], $p['domain'], $p['secure'], $p['httponly']);
        }
        session_destroy();
    }

    /** Flash message: set sekali, hilang setelah dibaca. */
    public static function flash(string $key, ?string $message = null)
    {
        if ($message !== null) {
            $_SESSION['_flash'][$key] = $message;
            return null;
        }
        $msg = $_SESSION['_flash'][$key] ?? null;
        unset($_SESSION['_flash'][$key]);
        return $msg;
    }

    /** URL beranda sesuai role. */
    public static function homeFor(?string $role): string
    {
        switch ($role) {
            case 'admin':  return BASE_URL . '/admin';
            case 'seller': return BASE_URL . '/penjual';
            default:       return BASE_URL . '/';
        }
    }

    /** Proteksi: wajib login dan role termasuk $roles. */
    public static function requireRole(array $roles): void
    {
        if (!self::isLoggedIn()) {
            self::flash('error', 'Silakan login terlebih dahulu.');
            header('Location: ' . BASE_URL . '/auth/login');
            exit;
        }
        if (!in_array(self::role(), $roles, true)) {
            http_response_code(403);
            die('403 - Anda tidak memiliki akses ke halaman ini.');
        }
    }

    // ---- CSRF ----
    public static function csrfToken(): string
    {
        if (empty($_SESSION['_csrf'])) {
            $_SESSION['_csrf'] = bin2hex(random_bytes(32));
        }
        return $_SESSION['_csrf'];
    }

    public static function verifyCsrf($token): bool
    {
        return !empty($_SESSION['_csrf']) && is_string($token) && hash_equals($_SESSION['_csrf'], $token);
    }
}
