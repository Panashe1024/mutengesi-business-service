<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

// Default route
$routes->get('/', 'Home::index');

// Health check route
$routes->get('health', function() {
    return json_encode([
        'status' => 'success', 
        'message' => 'Tengesa POS API is running', 
        'timestamp' => date('Y-m-d H:i:s')
    ]);
});

// Simple test route
$routes->get('test', function() {
    return "Tengesa POS API is working!";
});

// API Routes Group
$routes->group('api', function($routes) {
    
    // Companies Routes
    $routes->get('companies', 'Companies::index');
    $routes->get('companies/(:num)', 'Companies::show/$1');
    $routes->post('companies', 'Companies::create');
    $routes->put('companies/(:num)', 'Companies::update/$1');
    $routes->delete('companies/(:num)', 'Companies::delete/$1');
    
    // Test route for companies controller
    $routes->get('companies-test', 'Companies::test');
});