<?php

declare(strict_types=1);

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */

$routes->group('users', [
    'namespace' => 'App\\Modules\\UserManagement\\Controllers',
    'filter'    => ['auth', 'role:owner'],
], static function (RouteCollection $routes): void {
    $routes->get('/', 'UserManagementController::index');
    $routes->get('create', 'UserManagementController::create');
    $routes->post('store', 'UserManagementController::store');
    $routes->get('edit/(:num)', 'UserManagementController::edit/$1');
    $routes->post('update/(:num)', 'UserManagementController::update/$1');
    $routes->post('reset-password/(:num)', 'UserManagementController::resetPassword/$1');
    $routes->post('toggle-status/(:num)', 'UserManagementController::toggleStatus/$1');
});
