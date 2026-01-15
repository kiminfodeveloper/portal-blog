<?php
session_start();

spl_autoload_register(function ($class) {
    if (str_contains($class, 'App\\')) {
        $file = __DIR__ . '/../' . str_replace('\\', '/', $class) . '.php';
        if (file_exists($file)) {
            require_once $file;
        }
    }
});

use App\Core\Router;

$router = new Router();

// Public Routes
$router->add('GET', '/', 'HomeController@index');
$router->add('GET', '/post/{slug}', 'HomeController@show');
$router->add('GET', '/category/{slug}', 'HomeController@category');

// Auth Routes
$router->add('GET', '/login', 'AuthController@loginForm');
$router->add('POST', '/login', 'AuthController@login');
$router->add('GET', '/register', 'AuthController@registerForm');
$router->add('POST', '/register', 'AuthController@register');
$router->add('GET', '/logout', 'AuthController@logout');

// Dashboard Routes (Auth Required in Controller)
$router->add('GET', '/dashboard', 'DashboardController@index');
$router->add('GET', '/dashboard/create', 'DashboardController@create');
$router->add('POST', '/dashboard/store', 'DashboardController@store');
$router->add('GET', '/dashboard/edit/{id}', 'DashboardController@edit');
$router->add('POST', '/dashboard/update/{id}', 'DashboardController@update');
$router->add('GET', '/dashboard/delete/{id}', 'DashboardController@delete');

$router->dispatch($_SERVER['REQUEST_URI'], $_SERVER['REQUEST_METHOD']);
