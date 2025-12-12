<?php
require_once __DIR__ . '/../vendor/autoload.php';

use App\Controllers\MovieController;

header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type, Authorization');

// Manejar preflight requests
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit();
}

$method = $_SERVER['REQUEST_METHOD'];
$uri = $_SERVER['REQUEST_URI'];
$data = json_decode(file_get_contents('php://input'), true) ?? [];

// Agregar parámetros GET a los datos
if (!empty($_GET)) {
    $data = array_merge($data, $_GET);
}

// Rutas
if (preg_match('/\/movies$/', $uri)) {
    switch ($method) {
        case 'GET':
            MovieController::getAllMovies($data);
            break;
        case 'POST':
            MovieController::createMovie($data);
            break;
        default:
            http_response_code(405);
            echo json_encode(['error' => true, 'msg' => 'method_not_allowed']);
    }
} elseif (preg_match('/\/movies\/([a-f0-9-]+)$/', $uri, $matches)) {
    $data['id'] = $matches[1];
    
    switch ($method) {
        case 'GET':
            MovieController::getMovieById($data);
            break;
        case 'PUT':
            MovieController::updateMovie($data);
            break;
        case 'DELETE':
            MovieController::deleteMovie($data);
            break;
        default:
            http_response_code(405);
            echo json_encode(['error' => true, 'msg' => 'method_not_allowed']);
    }
} else {
    http_response_code(404);
    echo json_encode(['error' => true, 'msg' => 'endpoint_not_found']);
}
