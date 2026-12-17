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



$routes->group('api/profile', function ($routes) {

    // Profile
    $routes->get('(:num)', 'Api\ProfileController::getProfile/$1');
    $routes->post('update', 'Api\ProfileController::updateProfile');

    // Password
    $routes->post('change-password', 'Api\ProfileController::changePassword');

    // Images
    $routes->post('upload-images', 'Api\ProfileController::uploadImages');
    $routes->delete('delete-image/(:num)', 'Api\ProfileController::deleteImage/$1');
    $routes->get('image/(:num)', 'Api\ProfileController::viewImage/$1');

    // Biodata
    $routes->post('upload-biodata', 'Api\ProfileController::uploadBiodata');
    $routes->delete('delete-biodata', 'Api\ProfileController::deleteBiodata');
    $routes->get('biodata', 'Api\ProfileController::viewBiodata');

    // Account
    $routes->delete('delete-account', 'Api\ProfileController::deleteAccount');

});
