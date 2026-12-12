<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */

// --- Publik ---------------------------------------------------------------
$routes->get('/', 'Home::index');
$routes->get('buku/(:num)', 'Home::show/$1');

$routes->get('login', 'Auth::login');
$routes->post('login', 'Auth::attempt');
$routes->get('daftar', 'Auth::register');
$routes->post('daftar', 'Auth::store');

// --- Wajib login (semua peran) -------------------------------------------
$routes->group('', ['filter' => 'auth'], static function (RouteCollection $routes): void {
    $routes->post('logout', 'Auth::logout');
    $routes->get('saya', 'Member::loans');
    $routes->post('saya/pinjam/(:num)', 'Member::borrow/$1');
    $routes->post('saya/kembali/(:num)', 'Member::giveBack/$1');
});

// --- Khusus admin ----------------------------------------------------------
$routes->group('admin', [
    'filter'    => ['auth', 'role:admin'],
    'namespace' => 'App\Controllers\Admin',
], static function (RouteCollection $routes): void {
    $routes->get('/', 'Dashboard::index');
    $routes->get('dashboard', 'Dashboard::index');

    $routes->get('buku', 'Books::index');
    $routes->get('buku/baru', 'Books::create');
    $routes->post('buku', 'Books::store');
    $routes->get('buku/edit/(:num)', 'Books::edit/$1');
    $routes->post('buku/update/(:num)', 'Books::update/$1');
    $routes->post('buku/hapus/(:num)', 'Books::delete/$1');

    $routes->get('peminjaman', 'Loans::index');
    $routes->get('peminjaman/baru', 'Loans::create');
    $routes->post('peminjaman', 'Loans::store');
    $routes->post('peminjaman/kembali/(:num)', 'Loans::giveBack/$1');
});
