<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Home::index');
$routes->get('/antihackerlab', 'AntiHackerLab::index');
$routes->post('/antihackerlab/submit', 'AntiHackerLab::submit');
