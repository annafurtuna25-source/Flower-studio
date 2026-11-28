<?php

require_once __DIR__ . '/../controllers/CrudController.php';
require_once __DIR__ . '/../repositories/CrudRepository.php';
require_once __DIR__ . '/../utils/ErrorHandler.php';
require_once __DIR__ . '/../repositories/ProductQueryRepository.php';

function apiResponse($data, int $status = 200): void
{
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

function handleRequest(string $method, string $path): void
{
    $entities = require __DIR__ . '/../config/entities.php';

    $uri = trim($path, '/');

    $segments = $uri === ''
        ? []
        : explode('/', $uri);

    try {

        // API disponibil momentan doar local

        $localRequest = in_array(
            $_SERVER['REMOTE_ADDR'] ?? '',
            ['127.0.0.1', '::1'],
            true
        );

        if (!$localRequest) {

            ErrorHandler::send(
                403,
                'API disponibil momentan doar local'
            );

            return;
        }

        // Health Check

        if ($uri === 'health' && $method === 'GET') {

            apiResponse(['status' => 'ok']);

            return;
        }

        // Pagina principala API

        if ($uri === '' && $method === 'GET') {

            apiResponse([
                'name' => 'Flower Studio API',
                'status' => 'online',
                'entities' => array_keys($entities)
            ]);

            return;
        }

        $entity = $segments[0] ?? '';

        // Verificarea entitatii

        if (!isset($entities[$entity])) {

            ErrorHandler::send(
                404,
                'Endpoint-ul nu exista'
            );

            return;
        }

        // Utilizatorii sunt creati prin inregistrare

        if ($entity === 'utilizatori' && $method === 'POST') {

            ErrorHandler::send(
                405,
                'Folositi modulul de inregistrare'
            );

            return;
        }

        // GET /entitate
        // POST /entitate

        if (count($segments) === 1) {

            $controller = new CrudController(
                $entities[$entity]
            );

            switch ($method) {

case 'GET':

    if ($entity === 'produse' && !empty($_GET)) {

        $repository = new ProductQueryRepository();

        apiResponse(
            $repository->getProducts($_GET),
            200
        );

    } else {

        $controller->index();

    }

    break;

                case 'POST':
                    $controller->store();
                    break;

                default:
                    ErrorHandler::send(
                        405,
                        'Metoda HTTP nu este permisa'
                    );
            }

            return;
        }

        // Validarea ID-ului

        if (
            !ctype_digit($segments[1]) ||
            (int) $segments[1] <= 0
        ) {

            ErrorHandler::send(
                400,
                'ID invalid'
            );

            return;
        }

        $id = (int) $segments[1];

        // Endpoint-uri relationale

        if (count($segments) === 3 && $method === 'GET') {

            $relation = $segments[2];

            $relations = [

                'categorii' => [

                    'produse' => [
                        'entity' => 'produse',
                        'field' => 'id_categorie'
                    ]

                ],

                'comenzi' => [

                    'articole' => [
                        'entity' => 'articole-comenzi',
                        'field' => 'id_comanda'
                    ],

                    'livrari' => [
                        'entity' => 'livrari',
                        'field' => 'id_comanda'
                    ]

                ],

                'produse' => [

                    'componente' => [
                        'entity' => 'componente-produse',
                        'field' => 'id_produs'
                    ],

                    'recenzii' => [
                        'entity' => 'recenzii',
                        'field' => 'id_produs'
                    ]

                ],

                'buchete-personalizate' => [

                    'componente' => [
                        'entity' => 'componente-buchete',
                        'field' => 'id_buchet'
                    ],

                    'accesorii' => [
                        'entity' => 'accesorii-buchete',
                        'field' => 'id_buchet'
                    ]

                ],

                'utilizatori' => [

                    'comenzi' => [
                        'entity' => 'comenzi',
                        'field' => 'id_utilizator'
                    ],

                    'favorite' => [
                        'entity' => 'favorite',
                        'field' => 'id_utilizator'
                    ]

                ],

                'cosuri' => [

                    'articole' => [
                        'entity' => 'articole-cos',
                        'field' => 'id_cos'
                    ]

                ],

                'furnizori' => [

                    'flori' => [
                        'entity' => 'flori',
                        'field' => 'id_furnizor'
                    ]

                ]
            ];

            if (!isset($relations[$entity][$relation])) {

                ErrorHandler::send(
                    404,
                    'Relatia nu exista'
                );

                return;
            }

            $parentRepository = new CrudRepository(
                $entities[$entity]
            );

            if ($parentRepository->findById($id) === null) {

                ErrorHandler::send(
                    404,
                    'Inregistrarea principala nu exista'
                );

                return;
            }

            $config = $relations[$entity][$relation];

            $relatedController = new CrudController(
                $entities[$config['entity']]
            );

            $relatedController->related(
                $config['field'],
                $id
            );

            return;
        }

        // Operatii CRUD dupa ID

        if (count($segments) === 2) {

            $controller = new CrudController(
                $entities[$entity]
            );

            switch ($method) {

                case 'GET':
                    $controller->show($id);
                    break;

                case 'PUT':
                case 'PATCH':
                    $controller->update($id);
                    break;

                case 'DELETE':
                    $controller->destroy($id);
                    break;

                default:
                    ErrorHandler::send(
                        405,
                        'Metoda HTTP nu este permisa'
                    );
            }

            return;
        }

        ErrorHandler::send(
            404,
            'Ruta nu exista'
        );

    } catch (Throwable $e) {

        ErrorHandler::handle($e);
    }
}