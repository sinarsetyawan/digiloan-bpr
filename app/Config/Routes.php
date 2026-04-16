<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

// ── Public Routes ────────────────────────────────────────────────────────────
$routes->get('/',                   'Home::index');
$routes->get('login',               'Login::index');
$routes->post('login/authenticate', 'Login::authenticate');
$routes->get('logout',              'Login::logout');

// ── Protected Routes (require auth) ─────────────────────────────────────────
$routes->group('', ['filter' => 'auth'], function (RouteCollection $routes) {

    // Dashboard
    $routes->get('dashboard', 'Dashboard::index');

    // ── Nasabah ──────────────────────────────────────────────────
    $routes->get('nasabah',           'Nasabah::index');
    $routes->get('nasabah/create',    'Nasabah::create');
    $routes->post('nasabah/store',    'Nasabah::store');
    $routes->get('nasabah/edit/(:num)',   'Nasabah::edit/$1');
    $routes->post('nasabah/update/(:num)', 'Nasabah::update/$1');
    $routes->get('nasabah/delete/(:num)', 'Nasabah::delete/$1');

    // ── Kredit ───────────────────────────────────────────────────
    $routes->get('kredit',                 'Kredit::index');
    $routes->get('kredit/pengajuan',       'Kredit::pengajuan');
    $routes->post('kredit/store',          'Kredit::store');
    $routes->get('kredit/angsuran',        'Kredit::angsuran');
    $routes->get('kredit/detail/(:num)',   'Kredit::detail/$1');
    $routes->get('kredit/edit/(:num)',     'Kredit::edit/$1');
    $routes->post('kredit/update/(:num)',  'Kredit::update/$1');
    $routes->get('kredit/delete/(:num)',   'Kredit::delete/$1');

    // ── Pembayaran ───────────────────────────────────────────────
    $routes->get('pembayaran',              'Pembayaran::index');
    $routes->get('pembayaran/input',        'Pembayaran::input');
    $routes->post('pembayaran/store',       'Pembayaran::store');
    $routes->get('pembayaran/detail/(:num)','Pembayaran::detail/$1');

    // ── Laporan ──────────────────────────────────────────────────
    $routes->get('laporan/kredit',      'Laporan::kredit');
    $routes->get('laporan/pembayaran',  'Laporan::pembayaran');
    $routes->get('laporan/tunggakan',   'Laporan::tunggakan');

    // ── Master Data ──────────────────────────────────────────────
    $routes->get('master/jenis-kredit',           'Master::jenisKredit');
    $routes->post('master/jenis-kredit/store',    'Master::jenisKreditStore');
    $routes->post('master/jenis-kredit/update/(:num)', 'Master::jenisKreditUpdate/$1');
    $routes->get('master/jenis-kredit/delete/(:num)',  'Master::jenisKreditDelete/$1');

    $routes->get('master/suku-bunga',           'Master::sukuBunga');
    $routes->post('master/suku-bunga/store',    'Master::sukuBungaStore');
    $routes->post('master/suku-bunga/update/(:num)', 'Master::sukuBungaUpdate/$1');
    $routes->get('master/suku-bunga/delete/(:num)',  'Master::sukuBungaDelete/$1');

    // ── Manajemen User ───────────────────────────────────────────
    $routes->get('users',               'Users::index');
    $routes->get('users/create',        'Users::create');
    $routes->post('users/store',        'Users::store');
    $routes->get('users/edit/(:num)',   'Users::edit/$1');
    $routes->post('users/update/(:num)','Users::update/$1');
    $routes->get('users/delete/(:num)', 'Users::delete/$1');

    // ── Profil & Pengaturan ──────────────────────────────────────
    $routes->get('profil',              'Profil::index');
    $routes->post('profil/update',      'Profil::update');
    $routes->get('pengaturan',          'Pengaturan::index');
    $routes->post('pengaturan/update',  'Pengaturan::update');

});
