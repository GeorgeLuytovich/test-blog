<?php
declare(strict_types=1);

require __DIR__ . '/../vendor/autoload.php';

use shared\container\ContainerFactory;
use shared\routing\RouterInterface;

$requestUri = $_SERVER['REQUEST_URI'] ?? '/';
$path = parse_url($requestUri, PHP_URL_PATH);

if (!is_string($path) || $path === '' || $path[0] !== '/') {
    http_response_code(400);
    exit;
}

$container = ContainerFactory::create();
$router = $container->get(RouterInterface::class);

$route = $router->getRoute($path);
echo $route();

exit;