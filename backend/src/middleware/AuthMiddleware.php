<?php

require_once __DIR__ . '/../utils/SessionManager.php';
require_once __DIR__ . '/../repositories/UserRepository.php';

class AuthMiddleware
{
    // Verificarea autentificarii
    public static function requireAuth(PDO $pdo): array
    {
        $id = SessionManager::userId();

        if ($id === null) {
            throw new RuntimeException(
                'Utilizatorul nu este autentificat.',
                401
            );
        }

        $repository = new UserRepository($pdo);

        $user = $repository->findById($id);

        if (!$user || !(int) $user['activ']) {

            SessionManager::logout();

            throw new RuntimeException(
                'Utilizatorul nu este autentificat.',
                401
            );
        }

        return $user;
    }

    // Verificarea rolului
    public static function requireRole(
        PDO $pdo,
        string $role
    ): array {

        $user = self::requireAuth($pdo);

        if ($user['rol'] !== $role) {

            throw new RuntimeException(
                'Acces interzis.',
                403
            );
        }

        return $user;
    }

    // Verificarea drepturilor de administrator
    public static function requireAdmin(PDO $pdo): array
    {
        return self::requireRole($pdo, 'admin');
    }
}