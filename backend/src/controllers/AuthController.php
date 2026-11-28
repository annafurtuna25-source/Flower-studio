<?php

require_once __DIR__ . '/../services/AuthService.php';

class AuthController
{
    private AuthService $service;

    public function __construct(AuthService $service)
    {
        $this->service = $service;
    }

    // Inregistrarea utilizatorului
    public function register(): void
    {
        try {
            $data = $this->readBody();

            $user = $this->service->register($data);

            $this->respond(201, [
                'message' => 'Contul a fost creat cu succes.',
                'user' => $user
            ]);

        } catch (InvalidArgumentException $e) {
            $this->error(
                400,
                'VALIDATION_ERROR',
                $e->getMessage()
            );

        } catch (PDOException $e) {
            if ((string) $e->getCode() === '23000') {
                $this->error(
                    409,
                    'CONFLICT',
                    'Exista deja un cont cu acest email.'
                );
            } else {
                $this->error(
                    500,
                    'INTERNAL_ERROR',
                    'Eroare interna a serverului.'
                );
            }

        } catch (RuntimeException $e) {
            if ($e->getCode() === 409) {
                $this->error(
                    409,
                    'CONFLICT',
                    $e->getMessage()
                );
            } else {
                $this->error(
                    500,
                    'INTERNAL_ERROR',
                    'Eroare interna a serverului.'
                );
            }

        } catch (Throwable $e) {
            $this->error(
                500,
                'INTERNAL_ERROR',
                'Eroare interna a serverului.'
            );
        }
    }

    // Autentificarea utilizatorului
    public function login(): void
    {
        try {
            $data = $this->readBody();

            $user = $this->service->login($data);

            $this->respond(200, [
                'message' => 'Autentificare reusita.',
                'user' => $user
            ]);

        } catch (InvalidArgumentException $e) {
            $this->error(
                400,
                'VALIDATION_ERROR',
                $e->getMessage()
            );

        } catch (RuntimeException $e) {

            if ($e->getCode() === 401) {

                $this->error(
                    401,
                    'UNAUTHORIZED',
                    'Email sau parolă incorectă'
                );

            } elseif ($e->getCode() === 429) {

                $this->error(
                    429,
                    'TOO_MANY_REQUESTS',
                    'Prea multe încercări de autentificare. Încearcă peste 15 minute.'
                );

            } else {

                $this->error(
                    500,
                    'INTERNAL_ERROR',
                    'Eroare interna a serverului.'
                );
            }

        } catch (Throwable $e) {
            $this->error(
                500,
                'INTERNAL_ERROR',
                'Eroare interna a serverului.'
            );
        }
    }

    // Verificarea utilizatorului autentificat
    public function me(): void
    {
        try {
            $user = $this->service->me();

            $this->respond(200, [
                'authenticated' => true,
                'user' => $user
            ]);

        } catch (RuntimeException $e) {
            if ($e->getCode() === 401) {
                $this->error(
                    401,
                    'UNAUTHORIZED',
                    'Utilizatorul nu este autentificat.'
                );
            } else {
                $this->error(
                    500,
                    'INTERNAL_ERROR',
                    'Eroare interna a serverului.'
                );
            }

        } catch (Throwable $e) {
            $this->error(
                500,
                'INTERNAL_ERROR',
                'Eroare interna a serverului.'
            );
        }
    }

    // Deconectarea utilizatorului
    public function logout(): void
    {
        try {
            $this->service->logout();

            $this->respond(200, [
                'message' => 'Deconectare reusita.'
            ]);

        } catch (Throwable $e) {
            $this->error(
                500,
                'INTERNAL_ERROR',
                'Eroare interna a serverului.'
            );
        }
    }

    // Citirea datelor JSON
    private function readBody(): array
    {
        $body = file_get_contents('php://input');

        $data = json_decode($body, true);

        if (!is_array($data)) {
            throw new InvalidArgumentException(
                'Datele JSON nu sunt valide.'
            );
        }

        return $data;
    }

    // Returnarea raspunsului JSON
    private function respond(int $status, array $data): void
    {
        http_response_code($status);

        header('Content-Type: application/json; charset=utf-8');

        echo json_encode(
            $data,
            JSON_UNESCAPED_UNICODE |
            JSON_INVALID_UTF8_SUBSTITUTE
        );
    }

    // Gestionarea erorilor
    private function error(
        int $status,
        string $code,
        string $message
    ): void {
        $this->respond($status, [
            'error' => [
                'code' => $code,
                'message' => $message
            ]
        ]);
    }
}