<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */
// $routes->get('/', 'Home::index');
// $routes->get('/', 'DashboardController::index');


$routes->get(
    '/dashboard',
    'DashboardController::index'
);


$routes->match(
    ['get', 'post'],
    '/login',
    'AuthenticationController::login'
);

$routes->get(
    '/logout',
    'AuthenticationController::logout'
);

$routes->get('users', 'UsersController::index');
$routes->get('users/create', 'UsersController::create');
$routes->post('users/store', 'UsersController::store');

$routes->get(
    'advertisements',
    'AdvertisementController::index'
);

$routes->get(
    'advertisements/create',
    'AdvertisementController::create'
);

$routes->post(
    'advertisements/store',
    'AdvertisementController::store'
);

$routes->post(
    'advertisements/delete/(:num)',
    'AdvertisementController::delete/$1'
);

$routes->get(
    'advertisements/image/(:num)',
    'AdvertisementController::image/$1'
);




$routes->post('api/signup', 'Api\UsersController::signup');
$routes->post('api/login', 'Api\UsersController::login');