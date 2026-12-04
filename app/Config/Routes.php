<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */
$routes->get('/', 'Home::index');

// Akun 1 (tidak diubah, tetap seperti punyamu)
$routes->get('akun1', 'Akun1::index');
$routes->get('akun1/new', 'Akun1::new');
$routes->post('akun1', 'Akun1::store');
$routes->get('akun1/edit/(:any)', 'Akun1::edit/$1');
$routes->post('akun1/update/(:any)', 'Akun1::update/$1');
$routes->get('akun1/delete/(:any)', 'Akun1::delete/$1');
$routes->put('akun1/edit/(:any)', 'Akun1::update/$1');
$routes->post('akun1/delete/(:any)', 'Akun1::delete/$1');
$routes->delete('akun1/(:any)', 'Akun1::destroy/$1');

// Akun 2 (cocok dengan Controller Akun2 yang final)
$routes->get('akun2', 'Akun2::index');
$routes->get('akun2/new', 'Akun2::new');
$routes->post('akun2', 'Akun2::create');
$routes->get('akun2/edit/(:num)', 'Akun2::edit/$1');
$routes->post('akun2/update/(:num)', 'Akun2::update/$1');
$routes->get('akun2/delete/(:num)', 'Akun2::delete/$1');

// Akun 3
$routes->get('akun3', 'Akun3::index');
$routes->get('akun3/new', 'Akun3::new');
$routes->post('akun3', 'Akun3::create');
$routes->get('akun3/edit/(:num)', 'Akun3::edit/$1');
$routes->post('akun3/update/(:num)', 'Akun3::update/$1');
$routes->get('akun3/delete/(:num)', 'Akun3::delete/$1');

// Transaksi (Endpoint JSON AJAX + CRUD Part 1 & Part 2: Edit dan Detail)
$routes->get('transaksi/akun3', 'Transaksi::akun3');
$routes->get('Transaksi/akun3', 'Transaksi::akun3');
$routes->get('transaksi/status', 'Transaksi::status');
$routes->get('Transaksi/status', 'Transaksi::status');
$routes->get('transaksi', 'Transaksi::index');
$routes->get('transaksi/new', 'Transaksi::new');
$routes->post('transaksi', 'Transaksi::create');
$routes->get('transaksi/show/(:num)', 'Transaksi::show/$1');
$routes->get('transaksi/(:num)', 'Transaksi::show/$1');
$routes->get('transaksi/edit/(:num)', 'Transaksi::edit/$1');
$routes->get('transaksi/(:num)/edit', 'Transaksi::edit/$1');
$routes->post('transaksi/update/(:num)', 'Transaksi::update/$1');
$routes->post('transaksi/(:num)', 'Transaksi::update/$1');
$routes->put('transaksi/(:num)', 'Transaksi::update/$1');
$routes->put('transaksi/update/(:num)', 'Transaksi::update/$1');
$routes->get('transaksi/delete/(:num)', 'Transaksi::delete/$1');
$routes->post('transaksi/delete/(:num)', 'Transaksi::delete/$1');
$routes->delete('transaksi/(:num)', 'Transaksi::delete/$1');

// Penyesuaian (Jurnal Penyesuaian - Video #13)
$routes->get('penyesuaian/akun3', 'Penyesuaian::akun3');
$routes->get('Penyesuaian/akun3', 'Penyesuaian::akun3');
$routes->get('penyesuaian/status', 'Penyesuaian::status');
$routes->get('Penyesuaian/status', 'Penyesuaian::status');
$routes->get('penyesuaian', 'Penyesuaian::index');
$routes->get('penyesuaian/new', 'Penyesuaian::new');
$routes->post('penyesuaian', 'Penyesuaian::create');
$routes->get('penyesuaian/show/(:num)', 'Penyesuaian::show/$1');
$routes->get('penyesuaian/(:num)', 'Penyesuaian::show/$1');
$routes->get('penyesuaian/edit/(:num)', 'Penyesuaian::edit/$1');
$routes->get('penyesuaian/(:num)/edit', 'Penyesuaian::edit/$1');
$routes->post('penyesuaian/update/(:num)', 'Penyesuaian::update/$1');
$routes->post('penyesuaian/(:num)', 'Penyesuaian::update/$1');
$routes->put('penyesuaian/(:num)', 'Penyesuaian::update/$1');
$routes->put('penyesuaian/update/(:num)', 'Penyesuaian::update/$1');
$routes->get('penyesuaian/delete/(:num)', 'Penyesuaian::delete/$1');
$routes->post('penyesuaian/delete/(:num)', 'Penyesuaian::delete/$1');
$routes->delete('penyesuaian/(:num)', 'Penyesuaian::delete/$1');

// Jurnal Umum (Video #14)
$routes->get('jurnalumum', 'JurnalUmum::index');
$routes->post('jurnalumum', 'JurnalUmum::index');
$routes->get('jurnalumum/cetakjupdf', 'JurnalUmum::cetakjupdf');
$routes->post('jurnalumum/cetakjupdf', 'JurnalUmum::cetakjupdf');

// Posting / Buku Besar (Video #14)
$routes->get('posting', 'Posting::index');
$routes->post('posting', 'Posting::index');
$routes->get('posting/postingpdf', 'Posting::postingpdf');
$routes->post('posting/postingpdf', 'Posting::postingpdf');

// Neraca Saldo (Video #15)
$routes->get('neracasaldo', 'NeracaSaldo::index');
$routes->post('neracasaldo', 'NeracaSaldo::index');
$routes->get('neracasaldo/cetaknspdf', 'NeracaSaldo::cetaknspdf');
$routes->post('neracasaldo/cetaknspdf', 'NeracaSaldo::cetaknspdf');

// Neraca Lajur (Video #15)
$routes->get('neracalajur', 'NeracaLajur::index');
$routes->post('neracalajur', 'NeracaLajur::index');
$routes->get('neracalajur/cetaknlpdf', 'NeracaLajur::cetaknlpdf');
$routes->post('neracalajur/cetaknlpdf', 'NeracaLajur::cetaknlpdf');


// Laporan Keuangan (Video #17)
$routes->get('laporan/labarugi', 'Laporan::labarugi');
$routes->post('laporan/cetaklabarugipdf', 'Laporan::cetaklabarugipdf');
$routes->get('laporan/cetaklabarugipdf', 'Laporan::cetaklabarugipdf');

$routes->get('laporan/perubahanmodal', 'Laporan::perubahanmodal');
$routes->post('laporan/cetakperubahanmodalpdf', 'Laporan::cetakperubahanmodalpdf');
$routes->get('laporan/cetakperubahanmodalpdf', 'Laporan::cetakperubahanmodalpdf');

$routes->get('laporan/neraca', 'Laporan::neraca');
$routes->post('laporan/cetakneracapdf', 'Laporan::cetakneracapdf');
$routes->get('laporan/cetakneracapdf', 'Laporan::cetakneracapdf');

$routes->get('laporan/aruskas', 'Laporan::aruskas');
$routes->post('laporan/cetakaruskaspdf', 'Laporan::cetakaruskaspdf');
$routes->get('laporan/cetakaruskaspdf', 'Laporan::cetakaruskaspdf');


$routes->get('home/access_denied', 'Home::access_denied');

// User Management (Video #18 & #19) - Dibatasi hanya untuk administrator
$routes->get('users', 'Users::index', ['filter' => 'role:administrator']);
$routes->get('users/index', 'Users::index', ['filter' => 'role:administrator']);
$routes->get('users/add', 'Users::add', ['filter' => 'role:administrator']);
$routes->post('users/store', 'Users::store', ['filter' => 'role:administrator']);
$routes->post('users/activate', 'Users::activate', ['filter' => 'role:administrator']);
$routes->get('users/changepassword/(:num)', 'Users::changePassword/$1', ['filter' => 'role:administrator']);
$routes->post('users/setpassword', 'Users::setPassword', ['filter' => 'role:administrator']);
$routes->post('users/changegroup', 'Users::changeGroup', ['filter' => 'role:administrator']);
