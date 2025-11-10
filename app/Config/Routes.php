<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

$routes->get('/', 'Home::index');

// SPBU Routes
$routes->get('spbu', 'Spbu::index');
$routes->get('spbu/create', 'Spbu::create');
$routes->post('spbu/store', 'Spbu::store');
$routes->get('spbu/edit/(:num)', 'Spbu::edit/$1');
$routes->post('spbu/update/(:num)', 'Spbu::update/$1');
$routes->get('spbu/delete/(:num)', 'Spbu::delete/$1');