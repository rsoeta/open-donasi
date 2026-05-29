<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */
$routes->get('/', 'Home::index');
$routes->get('tentang', 'Home::tentang');

$routes->get('donasi/(:num)', 'Donasi::detail/$1');
$routes->post('donasi/submit/(:num)', 'Donasi::submit/$1');

$routes->get('login', 'Auth::index');
$routes->post('auth/process', 'Auth::process');
$routes->get('logout', 'Auth::logout');

// Mengelompokkan semua rute admin dan menguncinya dengan filter 'auth'
$routes->group('admin', ['filter' => 'auth'], function ($routes) {
    $routes->get('dashboard', 'Admin\Dashboard::index');

    // Rute untuk Kelola Program Donasi
    $routes->get('donasi', 'Admin\Donasi::index');
    $routes->get('donasi/status/(:num)/(:segment)', 'Admin\Donasi::status/$1/$2');
    $routes->post('donasi/delete/(:num)', 'Admin\Donasi::delete/$1');

    // Rute untuk Tambah/Edit Program Donasi
    $routes->get('donasi/add', 'Admin\Donasi::create');
    $routes->post('donasi/store', 'Admin\Donasi::store');
    $routes->get('donasi/edit/(:num)', 'Admin\Donasi::edit/$1');
    $routes->post('donasi/update/(:num)', 'Admin\Donasi::update/$1');
    $routes->post('donasi/uploadImage', 'Admin\Donasi::uploadImage'); // Untuk upload otomatis TinyMCE

    // Rute untuk Laporan 
    $routes->get('laporan', 'Admin\Laporan::index');
    $routes->get('laporan/excel-program', 'Admin\Laporan::excelProgram');
    $routes->get('laporan/excel-donatur', 'Admin\Laporan::excelDonatur');

    // Rute untuk Kelola Harga Barang
    $routes->get('items', 'Admin\Items::index');
    $routes->post('items/update', 'Admin\Items::updateHarga');

    // Rute untuk Pengaturan Sistem
    $routes->get('pengaturan', 'Admin\Pengaturan::index');
    $routes->post('pengaturan/save', 'Admin\Pengaturan::save');
    $routes->post('pengaturan/test-wa', 'Admin\Pengaturan::testNotification');

    // Rute Konfirmasi Donasi Pending Masuk
    $routes->get('donasi/konfirmasi', 'Admin\Konfirmasi::index');
    $routes->post('donasi/verifikasi/(:num)/(:segment)', 'Admin\Konfirmasi::proses/$1/$2');

    // Rute untuk Transaksi Manual
    $routes->get('transaksi/add', 'Admin\Transaksi::add');
    $routes->post('transaksi/store', 'Admin\Transaksi::store');

    // Rute untuk Log Keamanan
    $routes->get('log-keamanan', 'Admin\LogKeamanan::index');
});
