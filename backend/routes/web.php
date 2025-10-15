<?php

use App\Core\Router;

$router = new Router(); # Routerインスタンスの生成

// Home
$router->get('/', 'HomeController@index');
$router->get('/home', 'HomeController@index');

// Login/Logout
$router->get('/login', 'LoginController@showLoginForm');
$router->post('/login', 'LoginController@login');
$router->post('/logout', 'LoginController@logout');

// Register
$router->get('/register', 'RegisterController@showRegisterForm');
$router->post('/register', 'RegisterController@register');


return $router;