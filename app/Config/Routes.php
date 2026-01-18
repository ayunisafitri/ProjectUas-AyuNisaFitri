<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

// =====================
// AUTH
// =====================
$routes->get('Auth/login', 'Auth::login');
$routes->post('Auth/login', 'Auth::prosesLogin');
$routes->get('Auth/register', 'Auth::register');
$routes->post('Auth/register', 'Auth::prosesRegister');
$routes->get('Auth/logout', 'Auth::logout');

// =====================
// DEFAULT ROUTE
// =====================
$routes->get('/', 'Auth::login');
$routes->get('Dashboard', 'Dashboard::index');

// =====================
// USER
// =====================
$routes->get('User', 'User::index');
$routes->get('User/add', 'User::add');
$routes->post('User/proses', 'User::proses');
$routes->get('User/edit/(:num)', 'User::edit/$1');
$routes->post('User/update/(:num)', 'User::update/$1');
$routes->get('User/delete/(:num)', 'User::delete/$1');

// =====================
// KATEGORI
// =====================
$routes->get('Kategori', 'Kategori::index');
$routes->get('Kategori/add', 'Kategori::add');
$routes->post('Kategori/proses', 'Kategori::proses');
$routes->get('Kategori/edit/(:num)', 'Kategori::edit/$1');
$routes->post('Kategori/update/(:num)', 'Kategori::update/$1');
$routes->get('Kategori/delete/(:num)', 'Kategori::delete/$1');

// =====================
// BUKU
// =====================
$routes->get('Buku', 'Buku::index');
$routes->get('Buku/add', 'Buku::add');
$routes->post('Buku/proses', 'Buku::proses');
$routes->get('Buku/edit/(:num)', 'Buku::edit/$1');
$routes->post('Buku/update/(:num)', 'Buku::update/$1');
$routes->get('Buku/delete/(:num)', 'Buku::delete/$1');

// =====================
// TRANSAKSI - PINJAM & KEMBALIKAN
// =====================

// ---------- PINJAM BUKU ----------
$routes->get('Transaksi/PinjamBuku', 'Transaksi::pinjamBuku');
$routes->post('Transaksi/PinjamBuku/proses', 'Transaksi::prosesPinjam');

// ---------- KEMBALIKAN BUKU ----------
$routes->get('Transaksi/KembalikanBuku', 'Transaksi::kembalikanBuku');
$routes->get('Transaksi/KembalikanBuku/proses/(:num)', 'Transaksi::prosesKembali/$1');

// =====================
// LAPORAN
// =====================
$routes->get('Laporan', 'Laporan::index');
$routes->get('Laporan/pinjam', 'Laporan::laporanPinjam');
$routes->get('Laporan/pengembalian', 'Laporan::laporanPengembalian');
