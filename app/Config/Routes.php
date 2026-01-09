<?php
$routes->get('/', 'Dashboard::profile');
$routes->get('/login', 'Dashboard::login');
$routes->post('/login', 'Dashboard::attemptLogin', ['filter' => 'csrf']);
$routes->get('/logout', 'Dashboard::logout');

$routes->get('/profile', 'Dashboard::profile');
$routes->post('admin/profile/update-info', 'Dashboard::updateProfileInfo');
$routes->post('admin/profile/change-password', 'Dashboard::changePassword');

$routes->get('products', 'Dashboard::product');
$routes->get('Dashboard/productAdd', 'Dashboard::productAdd');
$routes->post('Dashboard/save', 'Dashboard::save');
$routes->get('Dashboard/productEdit/(:num)', 'Dashboard::productEdit/$1');
$routes->post('Dashboard/productUpdate/(:num)', 'Dashboard::productUpdate/$1');
$routes->get('Dashboard/productDelete/(:num)', 'Dashboard::productDelete/$1');

$routes->get('/users', 'Dashboard::user');

$routes->get('logout', 'Dashboard::logout');



















