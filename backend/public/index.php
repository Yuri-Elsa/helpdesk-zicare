<?php

require __DIR__ . '/../vendor/autoload.php';

use App\Controllers\UserController;

$dotenv = Dotenv\Dotenv::createImmutable(__DIR__ . '/..');
$dotenv->load();

header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit;
}

$uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$method = $_SERVER['REQUEST_METHOD'];

$controller = new UserController();

if ($uri === '/api/user' && $method === 'POST') {
    $controller->store();
} elseif ($uri === '/api/roles' && $method === 'GET') {
    $controller->roles();
} elseif ($uri === '/api/rumah-sakit' && $method === 'GET') {
    $controller->rumahSakit();
} else {
    http_response_code(404);
    echo json_encode(['error' => 'Not found']);
}
