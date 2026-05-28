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

    // Dashboard — semua role
    $routes->get('dashboard', 'Dashboard::index');

    // Profil — semua role
    $routes->get('profil',           'Profil::index');
    $routes->post('profil/update',   'Profil::update');
    $routes->post('profil/password', 'Profil::password');
    $routes->post('profil/pin',      'Profil::pin');

    // ══════════════════════════════════════════════════════════
    // MODUL ADMIN — role:admin
    // ══════════════════════════════════════════════════════════
    $routes->group('admin', ['filter' => 'role:admin', 'namespace' => 'App\Controllers\Admin'], function (RouteCollection $routes) {

        // Manajemen User
        $routes->get('users',                'Users::index');
        $routes->get('users/create',         'Users::create');
        $routes->post('users/store',         'Users::store');
        $routes->get('users/edit/(:num)',    'Users::edit/$1');
        $routes->post('users/update/(:num)', 'Users::update/$1');
        $routes->get('users/delete/(:num)',  'Users::delete/$1');

        // Master Cabang
        $routes->get('master/cabang',                'MasterCabang::index');
        $routes->get('master/cabang/create',         'MasterCabang::create');
        $routes->post('master/cabang/store',         'MasterCabang::store');
        $routes->get('master/cabang/edit/(:num)',    'MasterCabang::edit/$1');
        $routes->post('master/cabang/update/(:num)', 'MasterCabang::update/$1');
        $routes->get('master/cabang/delete/(:num)',  'MasterCabang::delete/$1');

        // Master Jenis Usaha
        $routes->get('master/jenis-usaha',                'MasterJenisUsaha::index');
        $routes->get('master/jenis-usaha/create',         'MasterJenisUsaha::create');
        $routes->post('master/jenis-usaha/store',         'MasterJenisUsaha::store');
        $routes->get('master/jenis-usaha/edit/(:num)',    'MasterJenisUsaha::edit/$1');
        $routes->post('master/jenis-usaha/update/(:num)', 'MasterJenisUsaha::update/$1');
        $routes->get('master/jenis-usaha/delete/(:num)',  'MasterJenisUsaha::delete/$1');

        // Master Jenis Agunan
        $routes->get('master/jenis-agunan',                'MasterJenisAgunan::index');
        $routes->get('master/jenis-agunan/create',         'MasterJenisAgunan::create');
        $routes->post('master/jenis-agunan/store',         'MasterJenisAgunan::store');
        $routes->get('master/jenis-agunan/edit/(:num)',    'MasterJenisAgunan::edit/$1');
        $routes->post('master/jenis-agunan/update/(:num)', 'MasterJenisAgunan::update/$1');
        $routes->get('master/jenis-agunan/delete/(:num)',  'MasterJenisAgunan::delete/$1');

        // Master Produk Kredit
        $routes->get('master/produk-kredit',                'MasterProdukKredit::index');
        $routes->get('master/produk-kredit/create',         'MasterProdukKredit::create');
        $routes->post('master/produk-kredit/store',         'MasterProdukKredit::store');
        $routes->get('master/produk-kredit/edit/(:num)',    'MasterProdukKredit::edit/$1');
        $routes->post('master/produk-kredit/update/(:num)', 'MasterProdukKredit::update/$1');
        $routes->get('master/produk-kredit/delete/(:num)',  'MasterProdukKredit::delete/$1');

        // Parameter Sistem
        $routes->get('parameter',         'Parameter::index');
        $routes->post('parameter/update', 'Parameter::update');

        // Audit Trail
        $routes->get('audit-trail', 'AuditTrail::index');
    });

    // ══════════════════════════════════════════════════════════
    // MODUL SALES — role:sales,admin
    // ══════════════════════════════════════════════════════════
    $routes->group('sales', ['filter' => 'role:sales,admin', 'namespace' => 'App\Controllers\Sales'], function (RouteCollection $routes) {

        // Pipeline (Debitur)
        $routes->get('pipeline',                'Pipeline::index');
        $routes->get('pipeline/create',         'Pipeline::create');
        $routes->post('pipeline/store',         'Pipeline::store');
        $routes->get('pipeline/edit/(:num)',    'Pipeline::edit/$1');
        $routes->post('pipeline/update/(:num)', 'Pipeline::update/$1');
        $routes->get('pipeline/delete/(:num)',  'Pipeline::delete/$1');
        $routes->get('pipeline/view/(:num)',    'Pipeline::view/$1');

        // Prospek (Pengajuan Kredit)
        $routes->get('prospek',                       'Prospek::index');
        $routes->get('prospek/create/(:num)',         'Prospek::create/$1'); // debitur_id
        $routes->post('prospek/store',                'Prospek::store');
        $routes->get('prospek/edit/(:num)',           'Prospek::edit/$1');
        $routes->post('prospek/update/(:num)',        'Prospek::update/$1');
        $routes->get('prospek/view/(:num)',           'Prospek::view/$1');
        $routes->get('prospek/delete/(:num)',         'Prospek::delete/$1');
        $routes->post('prospek/upload/(:num)',        'Prospek::uploadDokumen/$1');
        $routes->get('prospek/dokumen/(:num)',        'Prospek::dokumen/$1');
        $routes->get('prospek/dokumen-delete/(:num)', 'Prospek::dokumenDelete/$1');
        $routes->post('prospek/submit/(:num)',        'Prospek::submitToAnalis/$1');
    });

    // ══════════════════════════════════════════════════════════
    // MODUL ANALIS — role:analis,admin
    // ══════════════════════════════════════════════════════════
    $routes->group('analis', ['filter' => 'role:analis,admin', 'namespace' => 'App\Controllers\Analis'], function (RouteCollection $routes) {

        // Antrian pengajuan
        $routes->get('antrian',                       'Antrian::index');
        $routes->post('antrian/ambil/(:num)',          'Antrian::ambil/$1');
        $routes->post('antrian/return-sales/(:num)',   'Antrian::returnToSales/$1');
        $routes->get('antrian/view/(:num)',            'Antrian::view/$1');

        // Lembar Analisa 1 — Keuangan
        $routes->get('keuangan/(:num)',        'AnalisaKeuangan::index/$1');
        $routes->post('keuangan/store/(:num)', 'AnalisaKeuangan::store/$1');

        // Lembar Analisa 2 — Kunjungan
        $routes->get('kunjungan/(:num)',        'AnalisaKunjungan::index/$1');
        $routes->post('kunjungan/store/(:num)', 'AnalisaKunjungan::store/$1');

        // Agunan
        $routes->get('agunan/(:num)',                'Agunan::index/$1');
        $routes->get('agunan/create/(:num)',         'Agunan::create/$1');
        $routes->post('agunan/store/(:num)',         'Agunan::store/$1');
        $routes->get('agunan/detail/(:num)',         'Agunan::detail/$1');
        $routes->post('agunan/detail/store/(:num)',  'Agunan::detailStore/$1');
        $routes->get('agunan/delete/(:num)',         'Agunan::delete/$1');

        // MAK
        $routes->get('mak/(:num)',              'Mak::index/$1');
        $routes->post('mak/store/(:num)',       'Mak::store/$1');
        $routes->post('mak/kirim/(:num)',       'Mak::kirim/$1');
    });

    // ══════════════════════════════════════════════════════════
    // MODUL PIMPINAN — role:pimpinan,admin
    // ══════════════════════════════════════════════════════════
    $routes->group('pimpinan', ['filter' => 'role:pimpinan,admin', 'namespace' => 'App\Controllers\Pimpinan'], function (RouteCollection $routes) {
        $routes->get('antrian',                       'Antrian::index');
        $routes->get('antrian/view/(:num)',           'Antrian::view/$1');
        $routes->post('antrian/approve/(:num)',       'Antrian::approve/$1');
        $routes->post('antrian/reject/(:num)',        'Antrian::reject/$1');
        $routes->post('antrian/return/(:num)',        'Antrian::returnToAnalis/$1');
    });
});
