<?php

/** @var \Laravel\Lumen\Routing\Router $router */

/*
|--------------------------------------------------------------------------
| Application Routes
|--------------------------------------------------------------------------
|
| Here is where you can register all of the routes for an application.
| It is a breeze. Simply tell Lumen the URIs it should respond to
| and give it the Closure to call when that URI is requested.
|
*/

$router->get('/', function () use ($router) {
    
    return $router->app->version(); 
});

//Cliente
$router->group(['prefix' => 'cliente'], function ($router) {

    $router->get('/', 'ClienteController@getAll');
    $router->post('/store', 'ClienteController@store');
    $router->get('/show/{id}', 'ClienteController@show');
    $router->put('/update/{id}', 'ClienteController@update');
    $router->delete('/delete/{id}', 'ClienteController@delete');
});

//Empresa
$router->group(['prefix' => 'empresa'], function ($router) {

    $router->get('/', 'EmpresaController@getAll');
    $router->post('/store', 'EmpresaController@store');
    $router->get('/show/{id}', 'EmpresaController@show');
    $router->put('/update/{id}', 'EmpresaController@update');
    $router->delete('/delete/{id}', 'EmpresaController@delete');
});

//Setor
$router->group(['prefix' => 'setor'], function ($router) {

    $router->get('/', 'SetorController@getAll');
    $router->post('/store', 'SetorController@store');
    $router->get('/show/{id}', 'SetorController@show');
    $router->put('/update/{id}', 'SetorController@update');
    $router->delete('/delete/{id}', 'SetorController@delete');
});

//Conhecimento Classe
$router->group(['prefix' => 'conhecimentoclasse'], function ($router) {

    $router->get('/', 'ConhecimentoClasseController@getAll');
    $router->post('/store', 'ConhecimentoClasseController@store');
    $router->get('/show/{id}', 'ConhecimentoClasseController@show');
    $router->put('/update/{id}', 'ConhecimentoClasseController@update');
    $router->delete('/delete/{id}', 'ConhecimentoClasseController@delete');

});