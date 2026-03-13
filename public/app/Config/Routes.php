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
$routes->get('/login', 'Halaman::login');
// $routes->get('/logout', 'Halaman::logout');
$routes->get('/rank_hasil/(:num)', 'Halaman::rank_hasil/$1');
$routes->get('/input', 'Home::index');

$routes->get('/logout', 'Admin::logout');
$routes->get('/admin', 'Admin::index');
$routes->get('/kriteria', 'Admin::kriteria');
$routes->get('/lokasi', 'Admin::lokasi');
$routes->get('/foto', 'Admin::foto');
$routes->get('/pengumuman', 'Admin::pengumuman');
