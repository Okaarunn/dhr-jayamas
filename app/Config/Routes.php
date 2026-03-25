<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

// Login Routes
$routes->get('/', 'Login::index');
$routes->get('login', 'Login::index');
$routes->post('login/login', 'Login::login');
$routes->get('login/logout', 'Login::logout');

// Dashboard Routes
$routes->get('dashboard', 'Dashboard::index');
$routes->post('dashboard/get_annual', 'Dashboard::get_annual');
$routes->post('dashboard/get_monthly', 'Dashboard::get_monthly');
$routes->post('dashboard/get_daily', 'Dashboard::get_daily');
$routes->post('dashboard/get_rework', 'Dashboard::get_rework');

// Master Routes
$routes->get('master', 'Master::index');
$routes->get('Master', 'Master::index');
$routes->match(['get', 'post'], 'master/(:any)', 'Master::$1');
$routes->match(['get', 'post'], 'Master/(:any)', 'Master::$1');

// Assembling Routes
$routes->get('assembling', 'Assembling::index');
$routes->get('Assembling', 'Assembling::index');
$routes->match(['get', 'post'], 'assembling/(:any)', 'Assembling::$1');
$routes->match(['get', 'post'], 'Assembling/(:any)', 'Assembling::$1');

// Quality Routes
$routes->get('quality', 'Quality::index');
$routes->get('Quality', 'Quality::index');
$routes->match(['get', 'post'], 'quality/(:any)', 'Quality::$1');
$routes->match(['get', 'post'], 'Quality/(:any)', 'Quality::$1');

// Packing Routes
$routes->get('packing', 'Packing::index');
$routes->get('Packing', 'Packing::index');
$routes->match(['get', 'post'], 'packing/(:any)', 'Packing::$1');
$routes->match(['get', 'post'], 'Packing/(:any)', 'Packing::$1');

// Rework Routes
$routes->get('rework', 'Rework::index');
$routes->get('Rework', 'Rework::index');
$routes->match(['get', 'post'], 'rework/(:any)', 'Rework::$1');
$routes->match(['get', 'post'], 'Rework/(:any)', 'Rework::$1');

// Report Routes
$routes->get('report', 'Report::index');
$routes->get('Report', 'Report::index');
$routes->match(['get', 'post'], 'report/(:any)', 'Report::$1');
$routes->match(['get', 'post'], 'Report/(:any)', 'Report::$1');

// Other Routes
$routes->get('other', 'Other::index');
$routes->get('Other', 'Other::index');
$routes->match(['get', 'post'], 'other/(:any)', 'Other::$1');
$routes->match(['get', 'post'], 'Other/(:any)', 'Other::$1');

// Backup Routes
$routes->get('backup', 'Backup::index');
$routes->get('Backup', 'Backup::index');
$routes->match(['get', 'post'], 'backup/(:any)', 'Backup::$1');
$routes->match(['get', 'post'], 'Backup/(:any)', 'Backup::$1');

