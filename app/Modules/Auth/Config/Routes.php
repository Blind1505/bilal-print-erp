<?php

declare(strict_types=1);

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */

$routes->get('login', '\\App\\Modules\\Auth\\Controllers\\AuthController::index');
$routes->post('login', '\\App\\Modules\\Auth\\Controllers\\AuthController::login');
$routes->get('logout', '\\App\\Modules\\Auth\\Controllers\\AuthController::logout', [
    'filter' => 'auth',
]);
