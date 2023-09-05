<?php

/** @var \Laravel\Lumen\Routing\Router $router */

use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Laravel\Lumen\Routing\Router;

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

$router->options(
    '/{any:.*}',
    ['middleware' => 'cors', function () {
        return response('', 200);
    }]
);

$router->group(['prefix' => 'api/v1'], function () use (&$router) {
    
    $router->post('login', 'AuthController@login');
    $router->post('login-dev', 'AuthController@loginDev');

    $router->group(['middleware' => 'auth:api'], function () use (&$router) {
        $router->get('me', 'AuthController@me');
        $router->post('logout', 'AuthController@logout');
        // $router->post('refresh', 'AuthController@refresh');

        //cliente
        $router->group(['prefix' => 'cliente'], function ($router) {
            $router->get('/', 'ClienteController@getAll');
            $router->get('/simple', 'ClienteController@getAllSimple');
            $router->post('/store', 'ClienteController@store');
            $router->get('/show/{id}', 'ClienteController@show');
            $router->put('/update/{id}', 'ClienteController@update');
            $router->delete('/delete/{id}', 'ClienteController@delete');
        });

        //Empresa
        $router->group(['prefix' => 'empresa'], function ($router) {
        
            $router->get('/', 'EmpresaController@getAll');
            $router->get('/simple', 'EmpresaController@getAllSimple');
            $router->post('/store', 'EmpresaController@store');
            $router->get('/show/{id}', 'EmpresaController@show');
            $router->put('/update/{id}', 'EmpresaController@update');
            $router->delete('/delete/{id}', 'EmpresaController@delete');
        });
        
        //Setor
        $router->group(['prefix' => 'setor'], function ($router) {
        
            $router->get('/', 'SetorController@getAll');
            $router->get('/simple', 'SetorController@getAllSimple');
            $router->post('/store', 'SetorController@store');
            $router->get('/show/{id}', 'SetorController@show');
            $router->put('/update/{id}', 'SetorController@update');
            $router->delete('/delete/{id}', 'SetorController@delete');
        });
        
        //Conhecimento
        $router->group(['prefix' => 'conhecimento'], function ($router) {
        
            $router->get('/', 'ConhecimentoController@getAll');
            $router->get('/simple', 'ConhecimentoController@getAllSimple');
            $router->post('/store', 'ConhecimentoController@store');
            $router->get('/show/{id}', 'ConhecimentoController@show');
            $router->put('/update/{id}', 'ConhecimentoController@update');
            $router->delete('/delete/{id}', 'ConhecimentoController@delete');
        });
        
        //Conhecimento Classe
        $router->group(['prefix' => 'conhecimentoclasse'], function ($router) {
        
            $router->get('/', 'ConhecimentoClasseController@getAll');
            $router->get('/simple', 'ConhecimentoClasseController@getAllSimple');
            $router->post('/store', 'ConhecimentoClasseController@store');
            $router->get('/show/{id}', 'ConhecimentoClasseController@show');
            $router->put('/update/{id}', 'ConhecimentoClasseController@update');
            $router->delete('/delete/{id}', 'ConhecimentoClasseController@delete');
        });
        
        //Conhecimento Nivel
        $router->group(['prefix' => 'conhecimentonivel'], function ($router) {
        
            $router->get('/', 'ConhecimentoNivelController@getAll');
            $router->get('/simple', 'ConhecimentoNivelController@getAllSimple');
            $router->post('/store', 'ConhecimentoNivelController@store');
            $router->get('/show/{id}', 'ConhecimentoNivelController@show');
            $router->put('/update/{id}', 'ConhecimentoNivelController@update');
            $router->delete('/delete/{id}', 'ConhecimentoNivelController@delete');
        });
        
        //Projeto
        $router->group(['prefix' => 'projeto'], function ($router) {
        
            $router->get('/', 'ProjetoController@getAll');
            $router->post('/store', 'ProjetoController@store');
            $router->get('/show/{id}', 'ProjetoController@show');
            $router->put('/update/{id}', 'ProjetoController@update');
            $router->delete('/delete/{id}', 'ProjetoController@delete');
        });
        
        //Projeto Conhecimento
        $router->group(['prefix' => 'projetoconhecimento'], function ($router) {
        
            $router->get('/', 'ProjetoConhecimentoController@getAll');
            $router->post('/store', 'ProjetoConhecimentoController@store');
            $router->get('/show/{id}', 'ProjetoConhecimentoController@show');
            $router->put('/update/{id}', 'ProjetoConhecimentoController@update');
            $router->delete('/delete/{id}', 'ProjetoConhecimentoController@delete');
        });
        
        //Projeto Fase
        $router->group(['prefix' => 'projetofase'], function ($router) {
        
            $router->get('/', 'ProjetoFaseController@getAll');
            $router->post('/store', 'ProjetoFaseController@store');
            $router->get('/show/{id}', 'ProjetoFaseController@show');
            $router->put('/update/{id}', 'ProjetoFaseController@update');
            $router->delete('/delete/{id}', 'ProjetoFaseController@delete');
        });
        
        //Projeto Responsavel
        $router->group(['prefix' => 'projetoresponsavel'], function ($router) {
        
            $router->get('/', 'ProjetoResponsavelController@getAll');
            $router->post('/store', 'ProjetoResponsavelController@store');
            $router->get('/show/{id}', 'ProjetoResponsavelController@show');
            $router->put('/update/{id}', 'ProjetoResponsavelController@update');
            $router->delete('/delete/{id}', 'ProjetoResponsavelController@delete');
        });
        
        //Projeto Setor
        $router->group(['prefix' => 'projetosetor'], function ($router) {
        
            $router->get('/', 'ProjetoSetorController@getAll');
            $router->post('/store', 'ProjetoSetorController@store');
            $router->get('/show/{id}', 'ProjetoSetorController@show');
            $router->put('/update/{id}', 'ProjetoSetorController@update');
            $router->delete('/delete/{id}', 'ProjetoSetorController@delete');
        });
        
        //Projeto Status
        $router->group(['prefix' => 'projetostatus'], function ($router) {
        
            $router->get('/', 'ProjetoStatusController@getAll');
            $router->post('/store', 'ProjetoStatusController@store');
            $router->get('/show/{id}', 'ProjetoStatusController@show');
            $router->put('/update/{id}', 'ProjetoStatusController@update');
            $router->delete('/delete/{id}', 'ProjetoStatusController@delete');
        });


        $router->group(['prefix' => 'colaborador'], function ($router) {
        
            $router->get('/', 'ColaboradorController@getAll');
            $router->post('/store', 'ColaboradorController@store');
            $router->get('/show/{id}', 'ColaboradorController@show');
            $router->put('/update/{id}', 'ColaboradorController@update');
            $router->delete('/delete/{id}', 'ColaboradorController@delete');
        });
    });
});
