<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

// Keep auto-routing OFF for security (ICT600 Lab standard)
$routes->setAutoRoute(false);

// ============================================================
// PUBLIC PAGES (Accessible to everyone)
// Owner: Fakhira (Pages Controller)
// ============================================================
$routes->get('/', 'Pages::index');
$routes->get('about', 'Pages::about');
$routes->get('directory', 'Pages::directory');
$routes->get('policy', 'Pages::policy');

// ============================================================
// AUTHENTICATION (Login, Register, Logout)
// Owners: Aleeya (Login/Logout) & Nur Suhaila (Register)
// ============================================================
$routes->get('login', 'Auth::login');
$routes->post('login-process', 'Auth::loginProcess');
$routes->get('register', 'Auth::register');
$routes->post('register-process', 'Auth::registerProcess');
$routes->post('logout', 'Auth::logout'); // POST-only for CSRF safety

// ============================================================
// CUSTOMER AREA (Protected by 'auth' filter)
// Owners: Fakhira (Profile) & Nur Suhaila (Booking/Payment)
// ============================================================
$routes->group('', ['filter' => 'auth'], static function ($routes) {
    // Profile
    $routes->get('profile', 'Customer::profile');
    $routes->get('profile/edit', 'Customer::editProfile');
    $routes->post('profile/update', 'Customer::updateProfile');

    // Booking & Mock E-Payment
    $routes->get('booking', 'Booking::index');
    $routes->post('booking/submit', 'Booking::submit');
});

// ============================================================
// ADMIN AREA (Protected by 'admin' filter)
// Owner: Nur Suhaila (Admin Controller)
// ============================================================
$routes->group('admin', ['filter' => 'admin'], static function ($routes) {
    $routes->get('customers', 'Admin::customers');
    $routes->get('customers/edit/(:num)', 'Admin::editCustomer/$1');
    $routes->post('customers/update/(:num)', 'Admin::updateCustomer/$1');
    $routes->get('revenue', 'Admin::revenue');
});
