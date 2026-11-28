<?php

class SessionManager
{
    private const TIMEOUT = 1800;

    // Pornirea sesiunii
    public static function start(): void
    {
        if (session_status() === PHP_SESSION_ACTIVE) {
            return;
        }

        ini_set('session.use_strict_mode', '1');
        ini_set('session.use_only_cookies', '1');

        $secure = !empty($_SERVER['HTTPS'])
            && $_SERVER['HTTPS'] !== 'off';

        session_name('FLOWER_SESSION');

        session_set_cookie_params([
            'lifetime' => 0,
            'path' => '/Flower-studio/',
            'secure' => $secure,
            'httponly' => true,
            'samesite' => 'Lax'
        ]);

        session_start();

        // Verificarea expirarii sesiunii
        if (
            isset($_SESSION['last_activity']) &&
            time() - $_SESSION['last_activity'] >= self::TIMEOUT
        ) {
            self::logout();
            return;
        }

        $_SESSION['last_activity'] = time();
    }

    // Salvarea utilizatorului autentificat
    public static function login(array $user): void
    {
        self::start();

        if (session_status() !== PHP_SESSION_ACTIVE) {
            self::start();
        }

        session_regenerate_id(true);

        $_SESSION['user_id'] =
            (int) $user['id_utilizator'];

        $_SESSION['last_activity'] = time();
    }

    // Verificarea autentificarii
    public static function isAuthenticated(): bool
    {
        self::start();

        return isset($_SESSION['user_id']);
    }

    // Returnarea ID-ului utilizatorului
    public static function userId(): ?int
    {
        self::start();

        return isset($_SESSION['user_id'])
            ? (int) $_SESSION['user_id']
            : null;
    }

    // Deconectarea utilizatorului
    public static function logout(): void
    {
        if (session_status() !== PHP_SESSION_ACTIVE) {
            return;
        }

        $_SESSION = [];

        $params = session_get_cookie_params();

        setcookie(session_name(), '', [
            'expires' => time() - 3600,
            'path' => $params['path'],
            'domain' => $params['domain'],
            'secure' => $params['secure'],
            'httponly' => $params['httponly'],
            'samesite' => 'Lax'
        ]);

        session_destroy();
    }
}