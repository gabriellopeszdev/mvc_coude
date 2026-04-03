<?php
// public/index.php
session_start();

require_once __DIR__ . '/../vendor/autoload.php';
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../functions.php';

use Lopee\MvcCoude\RouteHandler\Router;

$router = new Router();

// Load routes
require_once __DIR__ . '/../routes.php';

// Dispatch request
$uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$method = $_SERVER['REQUEST_METHOD'];

$router->dispatch($uri, $method);
