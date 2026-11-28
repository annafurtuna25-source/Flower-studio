<?php

require_once __DIR__ . '/../services/ProdusService.php';

class ProdusController
{
    private ProdusService $service;

    public function __construct(ProdusService $service)
    {
        $this->service = $service;
    }

    private function response($data, int $status = 200): void
    {
        http_response_code($status);

        header('Content-Type: application/json; charset=UTF-8');

        echo json_encode(
            $data,
            JSON_UNESCAPED_UNICODE
        );
    }

    private function readBody(): array
    {
        $data = json_decode(
            file_get_contents('php://input'),
            true
        );

        if (!is_array($data)) {
            throw new InvalidArgumentException(
                'Date JSON invalide'
            );
        }

        return $data;
    }

    public function index(): void
    {
        $this->response(
            $this->service->getAll()
        );
    }

    public function show(int $id): void
    {
        $produs = $this->service->getById($id);

        if (!$produs) {
            $this->response([
                'error' => 'Produsul nu exista'
            ], 404);

            return;
        }

        $this->response($produs);
    }

    public function store(): void
    {
        try {
            $produs = $this->service->create(
                $this->readBody()
            );

            $this->response($produs, 201);

        } catch (InvalidArgumentException $e) {
            $this->response([
                'error' => $e->getMessage()
            ], 400);
        }
    }

    public function update(int $id): void
    {
        try {
            $produs = $this->service->update(
                $id,
                $this->readBody()
            );

            if (!$produs) {
                $this->response([
                    'error' => 'Produsul nu exista'
                ], 404);

                return;
            }

            $this->response($produs);

        } catch (InvalidArgumentException $e) {
            $this->response([
                'error' => $e->getMessage()
            ], 400);
        }
    }

    public function destroy(int $id): void
    {
        if (!$this->service->delete($id)) {
            $this->response([
                'error' => 'Produsul nu exista'
            ], 404);

            return;
        }

        $this->response([
            'message' => 'Produsul a fost sters cu succes'
        ]);
    }
}