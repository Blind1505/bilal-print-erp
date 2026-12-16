<?php

declare(strict_types=1);

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */

$routes->group('master-jasa', [
    'namespace' => 'App\\Modules\\MasterJasa\\Controllers',
    'filter'    => ['auth', 'role:admin'],
], static function (RouteCollection $routes): void {
    $routes->get('/', 'MasterJasaController::index');
    $routes->get('create', 'MasterJasaController::create');
    $routes->post('store', 'MasterJasaController::store');
    $routes->get('edit-price/(:num)', 'MasterJasaController::editPrice/$1');
    $routes->post('change-price/(:num)', 'MasterJasaController::changePrice/$1');
    $routes->get('history/(:num)', 'MasterJasaController::history/$1');
    $routes->post('deactivate/(:num)', 'MasterJasaController::deactivate/$1');
});
