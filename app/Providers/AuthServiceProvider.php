<?php

namespace App\Providers;

use App\Models\User;
use Firebase\JWT\JWT;
use Firebase\JWT\Key;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;

class AuthServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     *
     * @return void
     */
    public function register()
    {
        //
    }

    /**
     * Boot the authentication services for the application.
     *
     * @return void
     */
    public function boot(Request $request)
    {
        // Here you may define how you wish users to be authenticated for your Lumen
        // application. The callback which receives the incoming request instance
        // should return either a User instance or null. You're free to obtain
        // the User instance via an API token or any other method necessary.
        if(!auth()->check()){
            return new Response(['type'=> 'authentication', 'message'=> 'Sessão finalizada'], 401 , ['Content-Type' => 'application/json']);
        }
        // $this->app['auth']->viaRequest('api/v1', function (Request $request) {
        //     if (!$request->hasHeader('Authorization')) {
        //         dd($dadosAuth);
        //         return null;
        //     }
        //     $authorizationHeader = $request->header('Authorization');
        //     $token = str_replace('Bearer ', '', $authorizationHeader);

        //     $key = new Key(env('JWT_KEY'), 'HS256'); // ---> passei a key desta forma

        //     $dadosAuth = JWT::decode($token, $key);
        //     return User::where('email', $dadosAuth->email)->first();
        // });
    }
}
