<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */

// Route global aplikasi. Route fungsional didefinisikan di masing-masing modul.
$routes->get('/', 'Home::index');
$routes->get('test', '\\App\\Modules\\System\\Controllers\\TestController::index');
