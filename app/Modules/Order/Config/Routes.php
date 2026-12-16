<?php

declare(strict_types=1);

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */

$routes->group('order', [
    'namespace' => 'App\\Modules\\Order\\Controllers',
    'filter'    => ['auth', 'role:admin'],
], static function (RouteCollection $routes): void {
    $routes->get('/', 'OrderController::index');
    $routes->get('create', 'OrderController::createOrder');
    $routes->post('store', 'OrderController::store');
    $routes->get('detail/(:num)', 'OrderController::detail/$1');

    // Endpoint singular dipertahankan sementara sebagai endpoint legacy,
    // tetapi tetap dilindungi sampai tahap pembersihan endpoint terpisah.
    $routes->post('dtf-detail/save', 'OrderController::saveDtfDetail');
    $routes->post('dtf-details/save', 'OrderController::saveDtfDetails');

    $routes->post('production-status/update', 'OrderController::updateProductionStatus');
    $routes->post('assign-queue', 'OrderController::assignQueue');
});
