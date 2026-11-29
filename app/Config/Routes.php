<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */
$routes->get('/', 'Home::index');
$routes->get('kategori', 'Kategori::index');
$routes->get('kategori/new', 'Kategori::new');
$routes->post('kategori', 'Kategori::create');
$routes->get('kategori/(:num)/edit', 'Kategori::edit/$1');
$routes->post('kategori/(:num)', 'Kategori::update/$1');
$routes->post('kategori/(:num)/delete', 'Kategori::delete/$1');
