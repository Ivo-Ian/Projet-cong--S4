<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

// ─── Routes publiques ───────────────────────────────────────────────
$routes->get('/', 'Auth\AuthController::index');
$routes->get('login', 'Auth\AuthController::index');
$routes->post('login', 'Auth\AuthController::login');
$routes->get('logout', 'Auth\AuthController::logout');

// ─── Routes Employé ─────────────────────────────────────────────────
$routes->group('employe', ['filter' => 'auth:employe'], function ($routes) {
    $routes->get('dashboard', 'Employe\DashboardController::index');
    $routes->get('conges', 'Employe\CongeController::index');
    $routes->get('conges/new', 'Employe\CongeController::create');
    $routes->post('conges/store', 'Employe\CongeController::store');
    $routes->get('conges/(:num)', 'Employe\CongeController::show/$1');
    $routes->get('conges/cancel/(:num)', 'Employe\CongeController::cancel/$1');
    $routes->get('soldes', 'Employe\SoldeController::index');
});

// ─── Routes RH ──────────────────────────────────────────────────────
$routes->group('rh', ['filter' => 'auth:rh'], function ($routes) {
    $routes->get('dashboard', 'Rh\DashboardController::index');
    $routes->get('conges', 'Rh\CongeController::index');
    $routes->get('conges/(:num)', 'Rh\CongeController::show/$1');
    $routes->post('conges/(:num)/traiter', 'Rh\CongeController::traiter/$1');
    $routes->get('employes', 'Rh\EmployeController::index');
    $routes->get('employes/(:num)', 'Rh\EmployeController::show/$1');
    $routes->get('soldes', 'Rh\SoldeController::index');
});

// ─── Routes Admin ───────────────────────────────────────────────────
$routes->group('admin', ['filter' => 'auth:admin'], function ($routes) {
    $routes->get('dashboard', 'Admin\DashboardController::index');
    $routes->get('employes', 'Admin\EmployeController::index');
    $routes->get('employes/new', 'Admin\EmployeController::create');
    $routes->post('employes/store', 'Admin\EmployeController::store');
    $routes->get('employes/(:num)/edit', 'Admin\EmployeController::edit/$1');
    $routes->post('employes/(:num)/update', 'Admin\EmployeController::update/$1');
    $routes->get('employes/(:num)/delete', 'Admin\EmployeController::delete/$1');
    $routes->get('departements', 'Admin\DepartementController::index');
    $routes->get('types-conge', 'Admin\TypesCongeController::index');
    $routes->get('conges', 'Admin\CongeController::index');
});
