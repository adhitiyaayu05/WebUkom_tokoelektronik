<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

// Set the default namespace, controller and method that
// will be called when no URI is provided. If the third segment
// represents a controller with an index method, for example, it
// can be removed from the example below to improve your security.
$routes->setDefaultNamespace('App\Controllers');
$routes->setDefaultController('Home');
$routes->setDefaultMethod('index');

// The following route resolves the generic 404 – everything is404
// rendered by the system.
$routes->setTranslateURIDashes(false);
$routes->set404Override();
// The rest of the file is reserved for routing
// Routes:

// Dashboard
$routes->get('/', 'Home::index');

// Produk Routes
$routes->get('/produk', 'Produk::index');
$routes->get('/produk/create', 'Produk::create');
$routes->post('/produk/store', 'Produk::store');
$routes->get('/produk/edit/(:num)', 'Produk::edit/$1');
$routes->post('/produk/update/(:num)', 'Produk::update/$1');
$routes->get('/produk/delete/(:num)', 'Produk::delete/$1');
$routes->get('/produk/(:num)', 'Produk::show/$1');

// Disable Auto Routing
$routes->setAutoRoute(false);