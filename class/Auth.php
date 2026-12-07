<?php
// class/Auth.php: pemeriksaan status login dan role.
// Mengasumsikan session_start() sudah dipanggil di index.php dan helper redirect() tersedia.
class Auth
{
    public static function check(): bool
    {
        return isset($_SESSION['user']);
    }

    public static function user(): ?array
    {
        return $_SESSION['user'] ?? null;
    }

    public static function isAdmin(): bool
    {
        return (self::user()['role'] ?? '') === 'admin';
    }

    public static function requireLogin(): void
    {
        if (!self::check()) {
            set_flash('gagal', 'Silakan login terlebih dahulu.');
            redirect('auth/login');
        }
    }

    public static function requireRole(string $role): void
    {
        self::requireLogin();
        if ((self::user()['role'] ?? '') !== $role) {
            http_response_code(403);
            exit('403 - Anda tidak memiliki hak akses.');
        }
    }
}
