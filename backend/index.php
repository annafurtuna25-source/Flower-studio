<?php
$allowedOrigins = [
    'http://localhost'
];

$origin = $_SERVER['HTTP_ORIGIN'] ?? '';

if (in_array($origin, $allowedOrigins, true)) {
    header("Access-Control-Allow-Origin: $origin");
    header('Vary: Origin');
}

header(
    'Access-Control-Allow-Methods: GET, POST, PUT, PATCH, DELETE, OPTIONS'
);

header(
    'Access-Control-Allow-Headers: Content-Type, Authorization'
);

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(204);
    exit;
}

ini_set('display_errors', '0');
ini_set('log_errors', '1');

header('Content-Type: application/json; charset=UTF-8');

require_once __DIR__ . '/src/utils/ErrorHandler.php';

set_exception_handler([ErrorHandler::class, 'handle']);

set_error_handler(
    function ($severity, $message, $file, $line) {

        if (!(error_reporting() & $severity)) {
            return false;
        }

        throw new ErrorException(
            $message,
            0,
            $severity,
            $file,
            $line
        );
    }
);

require_once __DIR__ . '/src/config/env.php';
require_once __DIR__ . '/src/routes/api.php';

$method = $_SERVER['REQUEST_METHOD'];

$path = parse_url(
    $_SERVER['REQUEST_URI'],
    PHP_URL_PATH
);

$basePath = '/Flower-studio/backend';

if (
    $path === $basePath ||
    str_starts_with($path, $basePath . '/')
) {
    $path = substr($path, strlen($basePath));
}

$path = preg_replace(
    '#^/index\.php(?=/|$)#',
    '',
    $path
);

$path = '/' . trim($path, '/');

handleRequest($method, $path);