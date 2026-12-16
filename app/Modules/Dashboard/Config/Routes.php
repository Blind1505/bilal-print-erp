<?php

declare(strict_types=1);

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */

$routes->get('dashboard', '\\App\\Modules\\Dashboard\\Controllers\\DashboardController::index', [
    'filter' => ['auth', 'role:admin,owner'],
]);
