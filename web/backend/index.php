<?php
session_start();

require_once __DIR__ . '/core/Database.php';
require_once __DIR__ . '/core/Helpers.php';
require_once __DIR__ . '/core/Controller.php';
require_once __DIR__ . '/core/Router.php';

header('Content-Type: application/json; charset=utf-8');
$origin = $_SERVER['HTTP_ORIGIN'] ?? '';
if ($origin !== '') {
    header("Access-Control-Allow-Origin: $origin");
    header('Access-Control-Allow-Credentials: true');
}
header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') { http_response_code(200); exit; }

$router = new Router();
$router->add('auth',      'AuthController');
$router->add('registro',  'RegistroController');
$router->add('inicio',    'InicioController');
$router->add('productos', 'ProductosController');
$router->add('carrito',   'CarritoController');
$router->add('reservas',  'ReservasController');
$router->add('ubicacion', 'UbicacionController');
$router->dispatch();
