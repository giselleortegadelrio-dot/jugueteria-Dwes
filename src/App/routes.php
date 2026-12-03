<?php

$router->get('', 'PagesController@inicio');
$router->get('juguetes', 'JugueteController@index', 'ROLE_USER');
$router->get('juguetes/nuevo', 'JugueteController@formNew', 'ROLE_USER');
$router->get('juguetes/:id', 'JugueteController@show', 'ROLE_USER');
$router->get('juguetes/:id/delete', 'JugueteController@delete', 'ROLE_ADMIN');
$router->post('nuevo-juguete', 'JugueteController@create', 'ROLE_USER');
$router->post('juguetes/filter', 'JugueteController@filter', 'ROLE_USER');
$router->get('login', 'AuthController@login');
$router->get('register', 'AuthController@register');
$router->post('check-login', 'AuthController@checkLogin');
$router->post('register', 'AuthController@checkRegister');
$router->get('logout', 'AuthController@logout', 'ROLE_USER');
$router->get('captcha', 'CaptchaController@imagen');
$router->get('unauthorized', 'PagesController@unauthorized');
