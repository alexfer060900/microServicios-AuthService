<?php

$router->get('/', function () {
    return response()->json([
        'message' => 'Auth Service API',
        'version' => '1.0.0'
    ]);
});

/**
 * Auth routes (sin autenticación)
 */
$router->post('/auth/register', 'AuthController@register');
$router->post('/auth/login', 'AuthController@login');

/**
 * Auth routes (con autenticación)
 */
$router->group(['middleware' => 'auth'], function () use ($router) {
    $router->get('/auth/me', 'AuthController@me');
    $router->post('/auth/refresh', 'AuthController@refresh');
    $router->post('/auth/logout', 'AuthController@logout');
});
