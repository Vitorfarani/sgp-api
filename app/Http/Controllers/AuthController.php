<?php

namespace App\Http\Controllers;

use App\Exceptions\Handler;
use App\Models\User;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Http;
use \Tymon\JWTAuth\Exceptions\JWTException;

class AuthController extends BaseController
{
  
  public function __construct()
  {
      $this->middleware('auth:api', ['except' => ['login', 'loginDev']]);
  }

  public function loginDev(Request $request, Response $response)
  {
    if(env('APP_ENV') !== 'local') throw new Exception("Login não autorizado.", 401);
    try {
      $cpf = '74445189715';

      if(!$cpf) throw new Exception("Login inválido.", 400);

      $firstAccess = false;

      $user = User::where('cpf', $cpf)->first();

      // if(!$user) {
      //   $firstAccess = true;
      //   $colaborador = Colaborador::where('cpf', $cpf)->first();
      //    if(!$colaborador) throw new Exception("Usuário não encontrado.", 404);
      //
      // }

      if ($user) {
        if (!$token = auth()->login($user, true)) {
          throw new Exception('Unauthorized', 401);
        }

        $token_auth = [
          'access_token' => $token,
          'token_type' => 'bearer',
          'expires_in' => auth()->factory()->getTTL() * 60
        ];
        
      } else {
        throw new Exception("Usuário não encontrado.", 404);
      }
      return $this->createApiResponse(['token' => $token_auth, 'user' => $user]);
    } catch (\Throwable | JWTException | \Exception | Handler $e) {
      return $this->createApiResponse(['type' => 'Error', 'message' => $e->getMessage()], $e->getCode());
    }
  }
  public function login(Request $request, Response $response)
  {
    try {
      $jsonData = $request->json()->all();
      if (!$jsonData['code']) throw new Exception("Code inválido", 400);

      $responseSSO = Http::asForm()
        ->post(env('SSO_URL') . '/token', [
          'code' => $jsonData['code'],
          'client_id' => env('SSO_CLIENT_ID'),
          'client_secret' => env('SSO_CLIENT_SECRET'),
          'redirect_uri' => env('DOMAIN_FRONT') . '/login',
          'grant_type' => 'authorization_code',
        ]);

      if (!$responseSSO->successful())  throw new Exception($responseSSO->json()['error_description'], $responseSSO->status());

      $responseData = $responseSSO->json();

      $tokenParts = explode('.', $responseData['access_token']);
      $payload = base64_decode($tokenParts[1]);
      $payload = \json_decode($payload, true);

      $cpf = $payload['preferred_username'];

      if(!$cpf) throw new Exception("Login inválido.", 400);

      $firstAccess = false;

      $user = User::where('cpf', $cpf)->first();

      // if(!$user) {
      //   $firstAccess = true;
      //   $colaborador = Colaborador::where('cpf', $cpf)->first();
      //    if(!$colaborador) throw new Exception("Usuário não encontrado.", 404);
      //
      // }

      if ($user) {
        if (!$token = auth()->login($user, true)) {
          throw new Exception('Unauthorized', 401);
        }

        $user->thumbnail = $payload['picture'];
        $user->save();

        $token_auth = [
          'access_token' => $token,
          'token_type' => 'bearer',
          'expires_in' => auth()->factory()->getTTL() * 60
        ];
        
      } else {
        throw new Exception("Usuário não encontrado.", 404);
      }
      return $this->createApiResponse(['token' => $token_auth, 'user' => $user]);
    } catch (\Throwable | JWTException | \Exception | Handler $e) {
      return $this->createApiResponse(['type' => 'Error', 'message' => $e->getMessage()], $e->getCode());
    }
  }
  /**
   * Get Usuário autenticado.
   *
   * @return \Illuminate\Http\JsonResponse
   */
  public function me()
  {
    return response()->json(auth()->user());
  }

  /**
   * Invalidate the token).
   *
   * @return \Illuminate\Http\JsonResponse
   */
  public function logout()
  {
    auth()->logout();

    return response()->json(['message' => 'Successfully logged out']);
  }

  /**
   * Refresh a token.
   *
   * @return \Illuminate\Http\JsonResponse
   */
  public function refresh()
  {
    return $this->respondWithToken(auth()->refresh());
  }

  /**
   * Get the token array structure.
   *
   * @param  string $token
   *
   * @return \Illuminate\Http\JsonResponse
   */
  protected function respondWithToken($token)
  {
    return response()->json([
      'access_token' => $token,
      'token_type' => 'bearer',
      'expires_in' => auth()->factory()->getTTL() * 60
    ]);
  }
}
