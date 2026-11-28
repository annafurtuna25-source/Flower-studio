<?php

require_once __DIR__ . '/../repositories/UserRepository.php';
require_once __DIR__ . '/../utils/SessionManager.php';
require_once __DIR__ . '/../utils/LoginRateLimiter.php';

class AuthService
{
    private UserRepository $repository;
    private LoginRateLimiter $rateLimiter;

    public function __construct(UserRepository $repository)
    {
        $this->repository = $repository;
        $this->rateLimiter = new LoginRateLimiter();
    }

    // Inregistrarea utilizatorului
    public function register(array $data): array
    {
        $nume = trim($data['nume'] ?? '');
        $prenume = trim($data['prenume'] ?? '');
        $email = strtolower(trim($data['email'] ?? ''));
        $parola = $data['parola'] ?? '';

        if (strlen($nume) < 2 || strlen($nume) > 100) {
            throw new InvalidArgumentException(
                'Numele trebuie sa contina intre 2 si 100 de caractere.'
            );
        }

        if (strlen($prenume) < 2 || strlen($prenume) > 100) {
            throw new InvalidArgumentException(
                'Prenumele trebuie sa contina intre 2 si 100 de caractere.'
            );
        }

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)
            || strlen($email) > 150) {
            throw new InvalidArgumentException(
                'Adresa de email nu este valida.'
            );
        }

        if (!is_string($parola)
            || strlen($parola) < 8
            || strlen($parola) > 72) {
            throw new InvalidArgumentException(
                'Parola trebuie sa contina intre 8 si 72 de octeti.'
            );
        }

        if ($this->repository->findByEmail($email)) {
            throw new RuntimeException(
                'Exista deja un cont cu acest email.',
                409
            );
        }

        $parolaHash = password_hash(
            $parola,
            PASSWORD_BCRYPT,
            ['cost' => 12]
        );

        return $this->repository->create([
            'nume' => $nume,
            'prenume' => $prenume,
            'email' => $email,
            'parola_hash' => $parolaHash,
            'telefon' => $data['telefon'] ?? null,
            'adresa' => $data['adresa'] ?? null
        ]);
    }

    // Autentificarea utilizatorului
    public function login(array $data): array
    {
        $email = is_string($data['email'] ?? null)
            ? strtolower(trim($data['email']))
            : '';

        $parola = $data['parola'] ?? '';

        $ip = $_SERVER['REMOTE_ADDR'] ?? 'unknown';

        // Validarea datelor
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)
            || strlen($email) > 150) {
            throw new RuntimeException(
                'Email sau parola incorecta.',
                401
            );
        }

        // Verificarea limitei de incercari
        $this->rateLimiter->check($email, $ip);

        if (!is_string($parola)
            || $parola === ''
            || strlen($parola) > 72) {

            $this->rateLimiter->fail($email, $ip);

            throw new RuntimeException(
                'Email sau parola incorecta.',
                401
            );
        }

        $user = $this->repository->findByEmail($email);

        if (
            !$user ||
            !password_verify($parola, $user['parola_hash']) ||
            !(int) $user['activ']
        ) {

            // Inregistrarea incercarii nereusite
            $this->rateLimiter->fail($email, $ip);

            throw new RuntimeException(
                'Email sau parola incorecta.',
                401
            );
        }

        // Resetarea incercarilor dupa login reusit
        $this->rateLimiter->reset($email, $ip);

        // Eliminarea hash-ului din raspuns
        unset($user['parola_hash']);

        // Crearea sesiunii
        SessionManager::login($user);

        return $user;
    }

    // Returnarea utilizatorului autentificat
    public function me(): array
    {
        $id = SessionManager::userId();

        if ($id === null) {
            throw new RuntimeException(
                'Utilizatorul nu este autentificat.',
                401
            );
        }

        $user = $this->repository->findById($id);

        if (!$user || !(int) $user['activ']) {
            SessionManager::logout();

            throw new RuntimeException(
                'Utilizatorul nu este autentificat.',
                401
            );
        }

        return $user;
    }

    // Deconectarea utilizatorului
    public function logout(): void
    {
        SessionManager::start();
        SessionManager::logout();
    }
}