<?php

require_once __DIR__ . '/../controllers/CrudController.php';
require_once __DIR__ . '/../repositories/CrudRepository.php';
require_once __DIR__ . '/../utils/ErrorHandler.php';
require_once __DIR__ . '/../repositories/ProductQueryRepository.php';

// Autentificare si autorizare
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../controllers/AuthController.php';
require_once __DIR__ . '/../services/AuthService.php';
require_once __DIR__ . '/../repositories/UserRepository.php';
require_once __DIR__ . '/../middleware/AuthMiddleware.php';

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

    header('Content-Type: application/json; charset=UTF-8');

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
                'entities' => array_keys($entities),
                'auth' => [
                    'POST /auth/register',
                    'POST /auth/login',
                    'GET /auth/me',
                    'POST /auth/logout'
                ]
            ]);

            return;
        }

        // =====================================
        // AUTENTIFICARE SI INREGISTRARE
        // =====================================

        if (($segments[0] ?? '') === 'auth') {

            $authRoutes = [
                'auth/register' => 'POST',
                'auth/login' => 'POST',
                'auth/me' => 'GET',
                'auth/logout' => 'POST'
            ];

            if (!isset($authRoutes[$uri])) {

                ErrorHandler::send(
                    404,
                    'Endpoint-ul de autentificare nu exista'
                );

                return;
            }

            if ($method !== $authRoutes[$uri]) {

                ErrorHandler::send(
                    405,
                    'Metoda HTTP nu este permisa'
                );

                return;
            }

            $pdo = getConnection();

            $userRepository = new UserRepository($pdo);

            $authService = new AuthService(
                $userRepository
            );

            $authController = new AuthController(
                $authService
            );

            switch ($uri) {

                case 'auth/register':
                    $authController->register();
                    break;

                case 'auth/login':
                    $authController->login();
                    break;

                case 'auth/me':
                    $authController->me();
                    break;

                case 'auth/logout':
                    $authController->logout();
                    break;
            }

            return;
        }

        // =====================================
        // ENDPOINT-URI CRUD
        // =====================================

        $entity = $segments[0] ?? '';

        if (!isset($entities[$entity])) {

            ErrorHandler::send(
                404,
                'Endpoint-ul nu exista'
            );

            return;
        }

        // =====================================
        // AUTORIZARE PE ROLURI - PASUL 4
        // =====================================

        // Entitati care pot fi citite public

        $publicEntities = [
            'produse',
            'categorii',
            'flori',
            'ambalaje',
            'panglici',
            'accesorii',
            'promotii',
            'componente-produse'
        ];

        // Operatii care necesita rolul admin

        $adminMethods = [
            'POST',
            'PUT',
            'PATCH',
            'DELETE'
        ];

        $requiresAdmin =
            in_array($method, $adminMethods, true) ||
            !in_array($entity, $publicEntities, true);

        // Verificarea relatiilor publice

        if ($method === 'GET' && count($segments) === 3) {

            $publicRelations = [
                'categorii/produse',
                'produse/componente'
            ];

            $relationKey =
                $entity . '/' . $segments[2];

            if (!in_array(
                $relationKey,
                $publicRelations,
                true
            )) {
                $requiresAdmin = true;
            }
        }

        // Verificarea autentificarii si a rolului

        if ($requiresAdmin) {

            try {

                AuthMiddleware::requireAdmin(
                    getConnection()
                );

            } catch (RuntimeException $e) {

                $status = (int) $e->getCode();

                if ($status === 401 || $status === 403) {

                    ErrorHandler::send(
                        $status,
                        $e->getMessage()
                    );

                    return;
                }

                throw $e;
            }
        }

        // Protejarea datelor utilizatorilor.
        // Profilul propriu este disponibil prin auth/me.
        // CRUD generic este dezactivat pana la
        // implementarea unui controller dedicat.

        if ($entity === 'utilizatori') {

            ErrorHandler::send(
                405,
                'Folositi modulul dedicat utilizatorilor'
            );

            return;
        }

        // =====================================
        // GET /entitate
        // POST /entitate
        // =====================================

        if (count($segments) === 1) {

            $controller = new CrudController(
                $entities[$entity]
            );

            switch ($method) {

                case 'GET':

                    if (
                        $entity === 'produse' &&
                        !empty($_GET)
                    ) {

                        $repository =
                            new ProductQueryRepository();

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

        // =====================================
        // ENDPOINT-URI RELATIONALE
        // =====================================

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

        // =====================================
        // OPERATII CRUD DUPA ID
        // =====================================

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