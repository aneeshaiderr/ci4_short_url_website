<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Home::index');
$routes->post('url-shortener', 'URLController::urlShortener');
$routes->match(["get","post"],"url-shortener", "URLController::urlShortener");


