<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
// $routes->get('/', 'Home::index');

$routes->get('/', 'Halaman::index');
$routes->get('/tentang', 'Halaman::tentang');
$routes->get('/contact', 'Halaman::contact');
$routes->get('/galery', 'Halaman::galery');
$routes->get('/detgal/(:num)', 'Halaman::detail_gambar/$1');
// $routes->get('/login', 'Halaman::login');
// $routes->get('/logout', 'Halaman::logout');
$routes->get('/rank_hasil/(:any)', 'Halaman::rank_hasil/$1');
$routes->get('/input', 'Home::index');

// $routes->post('Halaman/login_akses', 'Halaman::login_akses');
$routes->post('Halaman/hitung', 'Halaman::hitung');
$routes->post('Halaman/hitung_admin', 'Halaman::hitung_admin');

// $routes->get('/logout', 'Admin::logout');
$routes->get('/admin', 'Admin::index');

$routes->get('admin/lokasi', 'Admin::lokasi');
$routes->post('Proses_Admin/tambah_lokasi', 'Proses_Admin::tambah_lokasi');
$routes->post('Proses_Admin/edit_lokasi/(:num)', 'Proses_Admin::edit_lokasi/$1');
$routes->get('/admin/dellok/(:num)', 'Proses_Admin::hapus_lokasi/$1');

$routes->get('admin/kriteria', 'Admin::kriteria');
$routes->post('Proses_admin/tambah_kriteria', 'Proses_Admin::tambah_kriteria');
$routes->get('/admin/delkrit/(:num)', 'Proses_Admin::hapus_kriteria/$1');
$routes->post('Proses_Admin/edit_kriteria/(:num)', 'Proses_Admin::edit_kriteria/$1');

$routes->get('admin/foto', 'Admin::foto');
$routes->post('Proses_Admin/tambah_gambar', 'Proses_Admin::tambah_gambar');
$routes->get('Proses_Admin/hapus_gambar/(:num)', 'Proses_Admin::hapus_gambar/$1');

$routes->get('admin/pengumuman', 'Admin::pengumuman');
$routes->post('Proses_Admin/tambah_pengumuman', 'Proses_Admin::tambah_pengumuman');
$routes->get('/admin/hapus_pengumuman/(:num)', 'Proses_Admin::hapus_pengumuman/$1');
$routes->post('Proses_Admin/edit_pengumuman/(:num)', 'Proses_Admin::edit_pengumuman/$1');

$routes->get('admin/data_akses', 'Admin::data_akses');
