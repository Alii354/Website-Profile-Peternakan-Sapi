<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

// --- RUTE HALAMAN PUBLIK ---
$routes->get('/', 'Page::index'); 
$routes->get('/profil', 'Page::profil');
$routes->get('/galeri', 'Galeri::index');
$routes->get('/kontak', 'Page::kontak');
$routes->get('/katalog', 'Katalog::index');

// --- RUTE OTENTIKASI ADMIN (Dapat Diakses Tanpa Login) ---
$routes->get('/admin', 'Admin\Login::index'); 
$routes->get('/admin/login', 'Admin\Login::index');
$routes->post('/admin/login/process', 'Admin\Login::process');
$routes->get('/admin/logout', 'Admin\Login::logout');

// Rute Registrasi Admin Baru
$routes->get('/admin/register', 'Admin\Login::register');
$routes->post('/admin/login/save_register', 'Admin\Login::save_register');

// --- GRUP RUTE ADMIN (Memerlukan Login / Filter Auth) ---
$routes->group('admin', ['filter' => 'auth'], function ($routes) {
    
    // Dashboard Utama
    $routes->get('dashboard', 'Admin\Dashboard::index');
    
    // Manajemen Katalog Sapi (CRUD)
    $routes->get('sapi', 'Admin\SapiController::index');
    $routes->get('sapi/create', 'Admin\SapiController::create');
    $routes->post('sapi/store', 'Admin\SapiController::store');
    $routes->get('sapi/edit/(:num)', 'Admin\SapiController::edit/$1');
    $routes->post('sapi/update/(:num)', 'Admin\SapiController::update/$1');
    $routes->post('sapi/delete/(:num)', 'Admin\SapiController::delete/$1');

    // === TAMBAHAN ROUTE UNTUK FITUR BARU ===
    // Ini yang menyebabkan error 404 jika tidak ada. 
    // Berfungsi menghubungkan tombol mata & keranjang ke Controller.
    $routes->post('sapi/toggle_visibilitas/(:num)', 'Admin\SapiController::toggle_visibilitas/$1');
    $routes->post('sapi/toggle_status/(:num)', 'Admin\SapiController::toggle_status/$1');
    // =======================================

    // Manajemen Galeri (CRUD)
    $routes->get('galeri', 'Admin\GaleriController::index');
    $routes->get('galeri/create', 'Admin\GaleriController::create');
    $routes->post('galeri/store', 'Admin\GaleriController::store');
    $routes->post('galeri/delete/(:num)', 'Admin\GaleriController::delete/$1');
});