<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Home::index');

service('auth')->routes($routes);

$routes->get('secure-admin-panel/login', static fn () => redirect()->to(site_url('login')));

$routes->group('secure-admin-panel', ['filter' => ['session', 'group:admin,superadmin']], static function ($routes): void {
    $routes->get('/', 'Admin\DashboardController::index');
    $routes->get('profile', 'Admin\DashboardController::profile');
    $routes->post('profile', 'Admin\DashboardController::updateProfile');
    $routes->get('users', 'Admin\UserManagementController::index');
    $routes->get('users/edit/(:num)', 'Admin\UserManagementController::edit/$1');
    $routes->post('users/edit/(:num)', 'Admin\UserManagementController::update/$1');
    $routes->post('users/ban/(:num)', 'Admin\UserManagementController::ban/$1');
    $routes->post('users/unban/(:num)', 'Admin\UserManagementController::unban/$1');
});

$routes->group('api', static function ($routes): void {
    $routes->options('(:any)', static fn () => service('response')->setStatusCode(204));

    $routes->post('auth/register', 'Api\AuthController::register');
    $routes->post('auth/login', 'Api\AuthController::login');

    $routes->get('auth/me', 'Api\AuthController::me', ['filter' => 'tokens']);
    $routes->post('auth/logout', 'Api\AuthController::logout', ['filter' => 'tokens']);

    $routes->get('access/user', 'Api\AccessController::userArea', ['filter' => ['tokens', 'group:user,admin,developer,superadmin']]);
    $routes->get('access/admin', 'Api\AccessController::adminArea', ['filter' => ['tokens', 'group:admin,superadmin']]);
    $routes->get('access/superadmin', 'Api\AccessController::superAdminArea', ['filter' => ['tokens', 'group:superadmin']]);

    $routes->post('roles/assign', 'Api\RoleController::assignRole', ['filter' => ['tokens', 'group:superadmin']]);
});
