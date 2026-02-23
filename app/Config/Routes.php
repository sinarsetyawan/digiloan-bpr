<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

// Home
$routes->get('/', 'Home::index');

// Login / Logout
$routes->get('login',               'Login::index');
$routes->post('login/authenticate', 'Login::authenticate');
$routes->get('logout',              'Login::logout');

// Dashboard (protected - perlu Auth filter)
$routes->get('dashboard', 'Dashboard::index');
