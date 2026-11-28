<?php

class ErrorHandler
{
    public static function send(
        int $status,
        string $message
    ): void {

        $codes = [
            400 => 'VALIDATION_ERROR',
            401 => 'UNAUTHORIZED',
            403 => 'FORBIDDEN',
            404 => 'NOT_FOUND',
            405 => 'METHOD_NOT_ALLOWED',
            409 => 'CONFLICT',
            429 => 'TOO_MANY_REQUESTS',
            500 => 'INTERNAL_ERROR'
        ];

        if ($status >= 500) {
            $message = 'Eroare interna a serverului';
        }

        http_response_code($status);

        header(
            'Content-Type: application/json; charset=UTF-8'
        );

        echo json_encode([
            'error' => [
                'code' => $codes[$status] ?? 'UNKNOWN_ERROR',
                'message' => $message
            ]
        ], JSON_UNESCAPED_UNICODE |
           JSON_INVALID_UTF8_SUBSTITUTE);
    }

    public static function handle(Throwable $e): void
    {
        if ($e instanceof InvalidArgumentException) {

            self::send(400, $e->getMessage());

            return;
        }

        if ($e instanceof PDOException) {

            $sqlState = (string) $e->getCode();

            if ($sqlState === '23000') {

                self::send(
                    409,
                    'Operatia incalca o relatie sau o constrangere'
                );

                return;
            }

            if (in_array(
                $sqlState,
                ['22001', '22003', '22007'],
                true
            )) {

                self::send(
                    400,
                    'Valorile introduse nu sunt valide'
                );

                return;
            }
        }

        // Log securizat, fara date sensibile
        error_log(
            '[Flower Studio] Eroare interna: ' .
            get_class($e)
        );

        self::send(
            500,
            'Eroare interna a serverului'
        );
    }
}