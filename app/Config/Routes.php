<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->setAutoRoute(false);

$routes->get('/', 'Pages::index');

//routes dashboard
//$routes->get('/dashboard', 'Dashboard::index');
// Dashboard hanya bisa diakses kalau login
$routes->get('/dashboard', 'Dashboard::index', ['filter' => 'auth']);


//routes about
$routes->get('hoa', 'Pages::hoa');
$routes->get('susunan', 'Pages::struktural');
$routes->get('pancajiwa', 'Pages::pancajiwa');

//routes news 
// app/Config/Routes.php
$routes->get('news', 'News::index');
$routes->get('news/create', 'News::create');
$routes->post('news/store', 'News::store');
$routes->get('news/edit/(:num)', 'News::edit/$1');
$routes->post('news/update/(:num)', 'News::update/$1');
$routes->post('news/delete/(:num)', 'News::delete/$1');
$routes->get('news/(:segment)', 'News::show/$1');


// routes unit
$routes->get('/kindergarten', 'Unit::kindergarten');
$routes->get('/ips', 'Unit::ips');
$routes->get('/iibs', 'Unit::iibs');
$routes->get('/exis', 'Unit::exis');
$routes->get('/educare', 'Unit::educare');

//TES KONEKSI DB
$routes->get('/testdb', 'TestDB::index');

$routes->setAutoRoute('legacy'); // untuk auto route lama
//login
$routes->get('/dev/hash', 'Dev\HashGenerator::index');
$routes->get('/login', 'Auth::login');
$routes->post('/attempt-login', 'Auth::attemptLogin');
$routes->get('/logout', 'Auth::logout');


// Dashboard hanya bisa diakses kalau login
