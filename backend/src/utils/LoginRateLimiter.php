<?php

require_once __DIR__ . '/../config/database.php';

class LoginRateLimiter
{
    private const MAX_ATTEMPTS = 5;
    private const BLOCK_MINUTES = 15;

    private PDO $pdo;

    public function __construct()
    {
        $this->pdo = getConnection();
    }

    // Verificarea blocarii temporare
    public function check(string $email, string $ip): void
    {
        $stmt = $this->pdo->prepare(
            "SELECT id FROM login_attempts
             WHERE email = ?
             AND ip_address = ?
             AND blocked_until > NOW()"
        );

        $stmt->execute([$email, $ip]);

        if ($stmt->fetch()) {
            throw new RuntimeException(
                'Prea multe incercari. Incearca peste 15 minute.',
                429
            );
        }
    }

    // Inregistrarea unei incercari nereusite
    public function fail(string $email, string $ip): void
    {
        $limit = self::MAX_ATTEMPTS;
        $minutes = self::BLOCK_MINUTES;

        $stmt = $this->pdo->prepare(
            "INSERT INTO login_attempts
                (email, ip_address, attempts, last_attempt)
             VALUES (?, ?, 1, NOW())

             ON DUPLICATE KEY UPDATE

             attempts = IF(
                 last_attempt <= DATE_SUB(
                     NOW(), INTERVAL $minutes MINUTE
                 ),
                 1,
                 attempts + 1
             ),

             blocked_until = CASE
                 WHEN blocked_until > NOW()
                     THEN blocked_until
                 WHEN attempts >= $limit
                     THEN DATE_ADD(
                         NOW(), INTERVAL $minutes MINUTE
                     )
                 ELSE NULL
             END,

             last_attempt = NOW()"
        );

        $stmt->execute([$email, $ip]);
    }

    // Resetarea dupa autentificarea reusita
    public function reset(string $email, string $ip): void
    {
        $stmt = $this->pdo->prepare(
            "DELETE FROM login_attempts
             WHERE email = ? AND ip_address = ?"
        );

        $stmt->execute([$email, $ip]);
    }
}