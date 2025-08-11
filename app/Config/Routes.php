<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Pelanggan::index');
$routes->get('/profil', 'Pelanggan::profil');

$routes->get('/login', 'Auth::login');
$routes->post('/login', 'Auth::loggingin');
$routes->get('/register', 'Auth::register');
$routes->post('/register', 'Auth::registerate');
$routes->get('/logout', 'Auth::logout');

$routes->get('/kategori', 'Pelanggan::kategori');
$routes->get('/kategori/(:num)', 'Pelanggan::kategoriDetail/$1');

$routes->get('/produk', 'Pelanggan::produk');
$routes->get('/produk/(:num)', 'Pelanggan::detail/$1');

$routes->get('/checkout', 'Transaksi::checkout');
$routes->get('/transaksi', 'Transaksi::index');
$routes->get('/transaksi/detail/(:segment)', 'Transaksi::detail/$1');
$routes->get('/transaksi/cetak-nota/(:segment)', 'Transaksi::cetakNota/$1');

$routes->get('keranjang', 'Pelanggan::keranjang');
$routes->get('keranjang/hapus/(:num)', 'Pelanggan::hapusCart/$1');

$routes->post('profil/edit/(:num)', 'Pelanggan::editProfil/$1');

$routes->post('keranjang/tambah/(:num)', 'Pelanggan::tambahCart/$1');
$routes->post('keranjang/edit/(:num)', 'Pelanggan::editCart/$1');

$routes->post('transaksi/success', 'Transaksi::success');

$routes->group('admin', [], function ($routes) {
    $routes->get('/', 'Admin::index');
    $routes->get('user-a', 'Admin::usera');
    $routes->get('user-p', 'Admin::userp');
    $routes->get('user-su', 'Admin::usersu');
    $routes->get('user-a/edit/(:num)', 'Admin::edita/$1');
    $routes->get('user-p/edit/(:num)', 'Admin::editp/$1');
    $routes->get('user-su/edit/(:num)', 'Admin::editsu/$1');
    $routes->get('user-a/tambah', 'Admin::tambaha');
    $routes->get('user-p/tambah', 'Admin::tambahp');
    $routes->get('user-su/tambah', 'Admin::tambahsu');
    $routes->get('user/hapus/(:num)', 'Admin::hapus/$1');

    $routes->get('transaksi', 'Admin::transaksi');
    $routes->get('transaksi/detail/(:segment)', 'Transaksi::detailAdmin/$1');
    $routes->get('transaksi/selesai-order/(:num)', 'Transaksi::selesaiOrder/$1');
    $routes->get('transaksi/cancel/(:num)', 'Transaksi::cancel/$1');
    $routes->get('transaksi/cetak-nota/(:segment)', 'Transaksi::cetakNota/$1');
    $routes->get('laporan', 'Admin::laporan');

    $routes->get('kategori', 'Produk::kategori');
    $routes->get('kategori/tambah', 'Produk::tambahKategori');
    $routes->get('kategori/edit/(:num)', 'Produk::editKategori/$1');
    $routes->get('kategori/hapus/(:num)', 'Produk::hapusKategori/$1');

    $routes->get('produk', 'Produk::index');
    $routes->get('produk/tambah', 'Produk::tambah');
    $routes->get('produk/edit/(:num)', 'Produk::edit/$1');
    $routes->get('produk/nonaktif/(:num)', 'Produk::nonaktif/$1');
    $routes->get('produk/aktif/(:num)', 'Produk::aktif/$1');

    $routes->post('user/tambah', 'Admin::tambah');
    $routes->post('user/edit/(:num)', 'Admin::update/$1');

    $routes->post('produk/tambah', 'Produk::create');
    $routes->post('produk/edit/(:num)', 'Produk::update/$1');

    $routes->post('kategori/tambah', 'Produk::createKategori');
    $routes->post('kategori/edit/(:num)', 'Produk::updateKategori/$1');

    $routes->post('transaksi/tambah', 'Transaksi::simpan');
    $routes->post('laporan/cetak', 'Admin::cetakLaporan');
});
