<?php

require_once __DIR__ . '/../services/CrudService.php';
require_once __DIR__ . '/../utils/ErrorHandler.php';

class CrudController
{
    private CrudService $service;

    public function __construct(array $config)
    {
        $this->service = new CrudService($config);
    }

    // Raspuns JSON

    private function respond(
        $data,
        int $status = 200
    ): void {

        if ($status >= 400) {

            ErrorHandler::send(
                $status,
                $data['error'] ?? 'A aparut o eroare'
            );

            return;
        }

        http_response_code($status);

        header(
            'Content-Type: application/json; charset=UTF-8'
        );

        echo json_encode(
            $data,
            JSON_UNESCAPED_UNICODE |
            JSON_INVALID_UTF8_SUBSTITUTE
        );
    }

    // Citirea si validarea formatului JSON

    private function getBody(): array
    {
        $data = json_decode(
            file_get_contents('php://input')
        );

        if (
            json_last_error() !== JSON_ERROR_NONE ||
            !is_object($data)
        ) {

            throw new InvalidArgumentException(
                'Datele JSON nu sunt valide.'
            );
        }

        return (array) $data;
    }

    // GET - Lista inregistrarilor

    public function index(): void
    {
        $this->respond(
            $this->service->getAll()
        );
    }

    // GET - Inregistrare dupa ID

    public function show(int $id): void
    {
        $item = $this->service->getById($id);

        if ($item === null) {

            ErrorHandler::send(
                404,
                'Inregistrarea nu exista'
            );

            return;
        }

        $this->respond($item);
    }

    // POST - Crearea unei inregistrari

    public function store(): void
    {
        $data = $this->getBody();

        $item = $this->service->create($data);

        $this->respond($item, 201);
    }

    // PUT/PATCH - Modificarea unei inregistrari

    public function update(int $id): void
    {
        $data = $this->getBody();

        $item = $this->service->update(
            $id,
            $data
        );

        if ($item === null) {

            ErrorHandler::send(
                404,
                'Inregistrarea nu exista'
            );

            return;
        }

        $this->respond($item);
    }

    // DELETE - Stergerea unei inregistrari

    public function destroy(int $id): void
    {
        if (!$this->service->delete($id)) {

            ErrorHandler::send(
                404,
                'Inregistrarea nu exista'
            );

            return;
        }

        $this->respond([
            'message' =>
                'Inregistrarea a fost stearsa cu succes'
        ]);
    }

    // GET - Date asociate prin relatii

    public function related(
        string $field,
        int $id
    ): void {

        $this->respond(
            $this->service->getRelated(
                $field,
                $id
            )
        );
    }
}