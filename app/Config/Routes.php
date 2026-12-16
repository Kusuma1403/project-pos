<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */
$routes->get('/', 'Home::index');
service('auth')->routes($routes);

$routes->group('', ['filter' => 'permission:kategori.kelola'], static function ($routes) {
    $routes->get('kategori', 'Kategori::index');
    $routes->get('kategori/new', 'Kategori::new');
    $routes->post('kategori', 'Kategori::create');
    $routes->get('kategori/(:num)/edit', 'Kategori::edit/$1');
    $routes->post('kategori/(:num)', 'Kategori::update/$1');
    $routes->post('kategori/(:num)/delete', 'Kategori::delete/$1');
});

$routes->get('produk', 'Produk::index', ['filter' => 'permission:produk.lihat']);

$routes->group('', ['filter' => 'permission:produk.kelola'], static function ($routes) {
    $routes->get('produk', 'Produk::index');
    $routes->get('produk/new', 'Produk::new');
    $routes->post('produk', 'Produk::create');
    $routes->get('produk/(:num)/edit', 'Produk::edit/$1');
    $routes->post('produk/(:num)', 'Produk::update/$1');
    $routes->post('produk/(:num)/delete', 'Produk::delete/$1');
    
});

$routes->get('profil', 'Profil::index');