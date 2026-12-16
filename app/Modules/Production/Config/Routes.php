<?php

declare(strict_types=1);

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */

$routes->group('production', [
    'namespace' => 'App\\Modules\\Production\\Controllers',
    'filter'    => ['auth', 'role:operator'],
], static function (RouteCollection $routes): void {
    $routes->get('/', 'ProductionController::index');
    $routes->post('status/update', 'ProductionController::updateStatus');
});
