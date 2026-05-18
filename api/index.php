<?php
require_once __DIR__ . '/src/Response.php';
require_once __DIR__ . '/src/Database.php';
require_once __DIR__ . '/src/Validator.php';
require_once __DIR__ . '/src/CityHandler.php';
require_once __DIR__ . '/src/LocalityHandler.php';
require_once __DIR__ . '/src/ParcelHandler.php';

$method = $_SERVER['REQUEST_METHOD'];
$resource = $_GET['resource'] ?? null;
$id = isset($_GET['id']) ? (int)$_GET['id'] : null;

if (!$resource) {
    $requestPath = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
    $scriptName  = rtrim($_SERVER['SCRIPT_NAME'], '/');
    $path        = $requestPath;
    if (stripos($path, $scriptName) === 0) {
        $path = substr($path, strlen($scriptName));
    } else {
        $scriptDir = rtrim(dirname($scriptName), '/\\');
        if (stripos($path, $scriptDir) === 0) {
            $path = substr($path, strlen($scriptDir));
        }
    }
    $segments = explode('/', trim($path, '/'));
    if (!empty($segments[0]) && $segments[0] !== basename($scriptName)) {
        $resource = $segments[0];
        if (isset($segments[1]) && ctype_digit($segments[1])) {
            $id = (int)$segments[1];
        }
    }
}

if ($method === 'OPTIONS') {
    http_response_code(204);
    exit;
}

if (!$resource) {
    Response::error('Missing resource parameter.', 400);
}

$db = Database::getInstance();

$handlers = [
    'city'     => CityHandler::class,
    'locality' => LocalityHandler::class,
    'parcel'   => ParcelHandler::class,
];

if (!isset($handlers[$resource])) {
    Response::error('Unknown resource: ' . $resource, 404);
}

$handlerClass = $handlers[$resource];
$handler = new $handlerClass($db);

$body = null;
if ($method === 'POST' || $method === 'PUT') {
    $input = file_get_contents('php://input');
    if ($input !== false && trim($input) !== '') {
        $body = json_decode($input, true);
        if ($body === null && json_last_error() !== JSON_ERROR_NONE) {
            Response::error('Invalid JSON body: ' . json_last_error_msg(), 400);
        }
    }
}

try {
    switch ($method) {
        case 'GET':
            if ($id !== null && $id !== 0) {
                $handler->getOne($id);
            }
            $handler->getAll($_GET);
            break;
        case 'POST':
            if ($body === null) {
                Response::error('Request body required.', 400);
            }
            $handler->create($body);
            break;
        case 'PUT':
            if ($id === null || $id === 0) {
                Response::error('Missing id parameter for update.', 400);
            }
            if ($body === null) {
                Response::error('Request body required.', 400);
            }
            $handler->update($id, $body);
            break;
        case 'DELETE':
            if ($id === null || $id === 0) {
                Response::error('Missing id parameter for delete.', 400);
            }
            $handler->delete($id);
            break;
        default:
            Response::error('Method not allowed.', 405);
    }
} catch (Throwable $e) {
    Response::error('Database error: ' . $e->getMessage(), 500);
}
