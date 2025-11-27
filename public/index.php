<?php

require_once __DIR__ . "/../src/controllers/ProductoController.php";

$uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

$uri = str_replace('/finaldw/api-php/public/', '', $uri);
$uri = trim($uri, '/');

$method = $_SERVER['REQUEST_METHOD'];

switch (true) {


    case preg_match('/producto\/([0-9]+)\/promocion$/', $uri) && $method === 'POST':
        $id = explode('/', $uri)[1];
        ProductoController::promocion($id);
        break;

    
    case $uri === 'productos' && $method === 'GET':
        ProductoController::listar();
        break;

    
    case $uri === 'producto' && $method === 'POST':
        ProductoController::crear();
        break;

    
    case preg_match('/producto\/([0-9]+)$/', $uri) && $method === 'GET':
        $id = explode('/', $uri)[1];
        ProductoController::obtener($id);
        break;

    
    case preg_match('/producto\/([0-9]+)$/', $uri) && $method === 'PUT':
        $id = explode('/', $uri)[1];
        ProductoController::editar($id);
        break;

    
    case preg_match('/producto\/([0-9]+)$/', $uri) && $method === 'DELETE':
        $id = explode('/', $uri)[1];
        ProductoController::eliminar($id);
        break;

    
    default:
        http_response_code(404);
        echo json_encode(["error" => "Ruta no encontrada"]);
}
