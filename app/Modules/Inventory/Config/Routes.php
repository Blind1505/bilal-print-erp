<?php

declare(strict_types=1);

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */

$routes->group('gudang', [
    'namespace' => 'App\\Modules\\Inventory\\Controllers',
    'filter' => ['auth', 'role:owner,admin,gudang'],
], static function (RouteCollection $routes): void {
    $routes->get('master', 'InventoryMasterController::index');
    $routes->post('master/category', 'InventoryMasterController::storeCategory');
    $routes->post('master/material', 'InventoryMasterController::storeMaterial');
    $routes->post('master/category/toggle/(:num)', 'InventoryMasterController::toggleCategory/$1');
    $routes->post('master/material/toggle/(:num)', 'InventoryMasterController::toggleMaterial/$1');
});
