<?php

class UserRepository
{
    private PDO $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    // Cautarea utilizatorului dupa email
    public function findByEmail(string $email): ?array
    {
        $sql = "SELECT * FROM users
                WHERE email = :email
                LIMIT 1";

        $stmt = $this->pdo->prepare($sql);

        $stmt->execute([
            'email' => $email
        ]);

        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        return $user ?: null;
    }

    // Cautarea utilizatorului dupa ID
    public function findById(int $id): ?array
    {
        $sql = "SELECT id_utilizator, nume, prenume,
                       email, telefon, adresa, rol,
                       data_inregistrare, activ
                FROM users
                WHERE id_utilizator = :id
                LIMIT 1";

        $stmt = $this->pdo->prepare($sql);

        $stmt->execute([
            'id' => $id
        ]);

        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        return $user ?: null;
    }

    // Inregistrarea unui utilizator nou
    public function create(array $data): array
    {
        $sql = "INSERT INTO users
                (nume, prenume, email, parola_hash,
                 telefon, adresa, rol, activ)
                VALUES
                (:nume, :prenume, :email, :parola_hash,
                 :telefon, :adresa, 'client', 1)";

        $stmt = $this->pdo->prepare($sql);

        $stmt->execute([
            'nume' => $data['nume'],
            'prenume' => $data['prenume'],
            'email' => $data['email'],
            'parola_hash' => $data['parola_hash'],
            'telefon' => $data['telefon'] ?? null,
            'adresa' => $data['adresa'] ?? null
        ]);

        $id = (int) $this->pdo->lastInsertId();

        return $this->findById($id);
    }
}