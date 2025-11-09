<?php

$uri = parse_url($_SERVER['REQUEST_URI'])['path'];


$routes = [
    "/" => "controllers/index.php",
    "/about" => "controllers/about.php",
    "/portfolio" => "controllers/portfolio.php",
];

function routeToController($uri, $routes)
{
    if (array_key_exists($uri, $routes)) {
        require $routes[$uri];
    }
}

;

routeToController($uri, $routes);