<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Home::index');


/**
 * Admin
 */

$routes->group('admin', ['namespace' => 'App\Controllers\Admin'], function($routes) {
    $routes->post('register', 'LoginController::RegisterUser', ['as' => 'admin.register']);
    $routes->post('login', 'LoginController::LoginUser', ['as' => 'admin.login']); 
});
       
 

$routes->get('login', 'FrontEnd\HomeController::Login', ['as' => 'login']);
$routes->get('register', 'FrontEnd\HomeController::Register', ['as' => 'register']);
$routes->get('dashboard', 'FrontEnd\HomeController::Dashboard', ['as' => 'dashboard']);
$routes->get('logout', 'FrontEnd\HomeController::Logout', ['as' => 'logout']);

$routes->group('api', ['namespace' => 'App\Controllers\Admin'], function($routes) {
    $routes->get('temp',  'SensorController::TempData',  ['as' => 'api.temp']);
    $routes->get('humid', 'SensorController::HumidData', ['as' => 'api.humid']);
    $routes->get('co2',   'SensorController::CO2Data',   ['as' => 'api.co2']);
    $routes->get('light',   'SensorController::LightData',   ['as' => 'api.light']);
    $routes->post('store', 'SensorController::storeData', ['as' => 'api.store']); 
    $routes->get('history', 'SensorController::History', ['as' => 'api.history']);
    $routes->get('history24h', 'SensorController::history24h', ['as' => 'api.history24h']);
    $routes->get('historyrange', 'SensorController::historyRange', ['as' => 'api.history.range']);
    $routes->get('status', 'SensorController::SystemStatus', ['as' => 'api.status']);
    $routes->get('alerts', 'SensorController::GetAlerts',  ['as' => 'api.alerts']);
    $routes->get('device/(:segment)','SensorController::getDevice/$1', ['as' => 'api.device.get']);
    $routes->post('device/(:segment)/auto', 'SensorController::setAuto/$1',   ['as' => 'api.device.auto']);
    $routes->post('device/(:segment)/on', 'SensorController::manualOn/$1',  ['as' => 'api.device.on']);
    $routes->post('device/(:segment)/off','SensorController::manualOff/$1', ['as' => 'api.device.off']);
});


$routes->group('api', ['namespace' => 'App\Controllers\Admin'], function($routes) {
    $routes->get('users', 'UserManagement::getUsers', ['as' => 'api.users.get']);
    $routes->get('users/(:num)', 'UserManagement::getUser/$1', ['as' => 'api.users.show']);
    $routes->post('users', 'UserManagement::createUser', ['as' => 'api.users.create']);
    $routes->put('users/(:num)', 'UserManagement::updateUser/$1', ['as' => 'api.users.update']);
    $routes->delete('users/(:num)', 'UserManagement::deleteUser/$1', ['as' => 'api.users.delete']);
});

// Add this to your Routes.php file
$routes->get('debug/session', function() {
    $session = session();
    echo '<pre>';
    echo 'Session Data:' . PHP_EOL;
    print_r($session->get());
    echo PHP_EOL . 'User Role: ' . ($session->get('Role') ?? 'NOT SET');
    echo '</pre>';
});