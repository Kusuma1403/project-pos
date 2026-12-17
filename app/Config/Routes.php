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
    $routes->get('produk/new', 'Produk::new');
    $routes->post('produk', 'Produk::create');
    $routes->get('produk/(:num)/edit', 'Produk::edit/$1');
    $routes->post('produk/(:num)', 'Produk::update/$1');
    $routes->post('produk/(:num)/delete', 'Produk::delete/$1');
    
});

$routes->get('profil', 'Profil::index');

$routes->post('profil/token', 'Token::create');
// API JSON: autentikasi token (bukan session)
$routes->group('api', ['filter' => 'tokens'], static function ($routes) {
    $routes->get('produk', 'Api\Produk::index', ['filter' => 'apiizin:produk.lihat']);
    $routes->get('produk/(:num)', 'Api\Produk::show/$1', ['filter' => 'apiizin:produk.lihat']);
    $routes->group('', ['filter' => 'apiizin:produk.kelola'], static function ($routes) {
        $routes->post('produk', 'Api\Produk::create');
        $routes->put('produk/(:num)', 'Api\Produk::update/$1');
        $routes->delete('produk/(:num)', 'Api\Produk::delete/$1');
    });
});