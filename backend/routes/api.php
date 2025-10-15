<?php

use App\Core\Router;

$router = new Router();

// ホーム API
$router->get('/api/home', 'HomeController@index');

// 認証API
$router->post('/api/login', 'LoginController@apiLogin');
$router->post('/api/register', 'RegisterController@apiRegister');
$router->post('/api/logout', 'LoginController@apiLogout');

// ユーザー情報取得API
$router->get('/api/user', 'HomeController@apiUserInfo');

return $router;
