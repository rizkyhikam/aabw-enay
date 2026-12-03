<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */
$routes->get('/login', 'Auth::login');
$routes->post('/login', 'Auth::login');
$routes->get('/logout', 'Auth::logout');

$routes->group('', ['filter' => 'auth'], static function ($routes) {
    $routes->get('/', 'Home::index');
    $routes->get('/akun1', 'Akun1::index');
    $routes->get('akun1/new', 'Akun1::new');
    $routes->post('akun1', 'Akun1::store');

    $routes->get('akun1/edit/(:num)', 'Akun1::edit/$1');
    $routes->post('akun1/edit/(:num)', 'Akun1::update/$1');
    $routes->delete('/akun1/(:any)', 'Akun1::destroy/$1');

    $routes->get('/akun2/new', 'Akun2::new');
    $routes->get('/akun2/(:segment)/edit', 'Akun2::edit/$1');
    $routes->post('/akun2/(:any)/edit', 'Akun2::edit/$1');

    $routes->get('/akun3/new', 'Akun3::new');
    $routes->post('/akun3/new', 'Akun3::create');
    $routes->get('/akun3/(:segment)/edit', 'Akun3::edit/$1');

    $routes->get('/transaksi', 'Transaksi::index');
    $routes->post('/transaksi', 'Transaksi::create');
    $routes->get('/transaksi/(:segment)/edit', 'Transaksi::edit/$1');
    $routes->get('/transaksi/akun3', 'Transaksi::akun3');
    $routes->get('/transaksi/status', 'Transaksi::status');
    $routes->resource('transaksi');

    $routes->get('/penyesuaian/new', 'Penyesuaian::new');
    $routes->get('/penyesuaian', 'Penyesuaian::index');
    $routes->post('/penyesuaian/(:any)', 'Penyesuaian::delete/$1');
    $routes->get('/penyesuaian/(:segment)/edit', 'Penyesuaian::edit/$1');
    $routes->get('/penyesuaian/(:any)', 'Penyesuaian::show/$1');

    $routes->get('/jurnalumum', 'JurnalUmum::index');
    $routes->post('/jurnalumum', 'JurnalUmum::index');
    $routes->post('/jurnalumum/cetakjudulpdf', 'JurnalUmum::cetakjudulpdf');

    $routes->get('/jurnalpenyesuaian', 'JurnalPenyesuaian::index');
    $routes->post('/jurnalpenyesuaian', 'JurnalPenyesuaian::index');
    $routes->post('/jurnalpenyesuaian/cetakjudulpdf', 'JurnalPenyesuaian::cetakjudulpdf');

    $routes->get('/neracasaldo', 'NeracaSaldo::index');
    $routes->post('/neracasaldo', 'NeracaSaldo::index');
    $routes->post('/neracasaldo/neracasalodpdf', 'NeracaSaldo::neracasalodpdf');

    $routes->get('/neracalajur', 'NeracaLajur::index');
    $routes->post('/neracalajur', 'NeracaLajur::index');
    $routes->post('/neracalajur/neracalajurpdf', 'NeracaLajur::neracalajurpdf');

    $routes->get('/posting', 'Posting::index');
    $routes->post('/posting', 'Posting::index');
    $routes->post('/posting/postingpdf', 'Posting::postingpdf');

    $routes->get('/labarugi', 'LabaRugi::index');
    $routes->post('/labarugi', 'LabaRugi::index');
    $routes->post('/labarugi/labarugipdf', 'LabaRugi::labarugipdf');

    $routes->get('/perubahanmodal', 'PerubahanModal::index');
    $routes->post('/perubahanmodal', 'PerubahanModal::index');
    $routes->post('/perubahanmodal/perubahanmodalpdf', 'PerubahanModal::perubahanmodalpdf');

    $routes->get('/neraca', 'Neraca::index');
    $routes->post('/neraca', 'Neraca::index');
    $routes->post('/neraca/neracapdf', 'Neraca::neracapdf');

    $routes->get('/aruskas', 'ArusKas::index');
    $routes->post('/aruskas', 'ArusKas::index');
    $routes->post('/aruskas/aruskaspdf', 'ArusKas::aruskaspdf');

    $routes->get('/user', 'User::index');
    $routes->get('/user/new', 'User::new');
    $routes->post('/user', 'User::create');
    $routes->get('/user/(:num)/edit', 'User::edit/$1');
    $routes->post('/user/(:num)/edit', 'User::update/$1');
    $routes->post('/user/(:num)', 'User::delete/$1');
    $routes->delete('/user/(:num)', 'User::delete/$1');

    $routes->resource('akun2');
    $routes->resource('akun3');
    $routes->resource('transaksi');
    $routes->resource('penyesuaian');
});
