<?php
/**
 * Este arquivo é parte do código fonte Uloc
 *
 * (c) Tiago Felipe <tiago@tiagofelipe.com>
 *
 * Para informações completas dos direitos autorais, por favor veja o arquivo LICENSE
 * distribuído junto com o código fonte.
 */

namespace App\Http\Controllers;

use Illuminate\Http\Response;
use Illuminate\Http\Request;
use Laravel\Lumen\Routing\Controller;
use Symfony\Component\HttpFoundation\File\Exception\AccessDeniedException as ExceptionAccessDeniedException;

abstract class BaseController extends Controller
{

    const MAX_RESULT_LIMIT = 200;

    const NAO_ENCONTRADO = "Objeto não encontrado";
    const METODO_NAO_DISPONIVEL = "Médodo não disponível para esta rota";

    protected $logger;
    protected $errorHandler;

    public function __construct()
    {
        
    }

    /**
     * Retorna o Json Web Token
     * @param Request $request
     * @return string|null
     */
    protected function getToken(Request $request)
    {
        /*
        * TODO: Verificar tipo de autenticação para retornar o token correto JWT|Token
        // */
        // $extractor = new AuthorizationHeaderTokenExtractor(
        //     'Bearer',
        //     'Authorization'
        // );

        // $token = $extractor->extract($request);

        // if (!$token) {
        //     return;
        // }

        // return $token;
    }

    /*
     * Cria uma resposta HTTP para a API
     * @return Response
    */
    protected function createApiResponse($data, $statusCode = 200)
    {
        return new Response($data, $statusCode != "0" ? $statusCode : 500 , ['Content-Type' => 'application/json']);
    }

    /**
     * @param $data
     * @param int $code
     * @return Response
     */
    protected function createApiResponseEncodeArray($data, $code = 200)
    {
        return $this->createApiResponse($data, $code, null, null, true);
    }

    /*
    * Serializa um objeto ou array
    * @return string a JSON encoded string on success or FALSE on failure.
    */
    protected function serialize($data, $type = 'json')
    {
        if($type === 'json') {
          $serialize = \json_encode($data, true);
        } else {
          $serialize = \json_decode($data, true);
        }

        return $serialize;
    }

    public function getPagination(Request $request, $default, $max)
    {
        $page = $request->query->getInt('page', 1);
        $limit = $request->query->getInt('limit', $default);
        $limit = $limit > $max ? $max : $limit;
        $offset = ($page * $limit) - $limit;
        return [$page, $limit, $offset];
    }

    public static $IMAGE_TYPES = array('jpg', 'png', 'jpeg', 'gif');

    public function bindFilters(Request $request = null, $searchs = [], $needUnidadeParam = true)
    {
        $filters = [];
        foreach ($searchs as $field) {
            $filters[$field] = $request->get($field);
        }

        $search = $request->get('search');
        if (!empty($search)) {
            $filters['search'] = $search;
        }

        $active = $request->get('active');
        if (!empty($active)) {
            $filters['active'] = $active;
        }

        $status = $request->get('status');
        if (!empty($status)) {
            $filters['status'] = $status;
        }

        return $filters;
    }

    public function checkAcl($acl, $ownerId = null, $orRole = null)
    {
    //     $user = $this->getUser();
    //     if (is_array($acl)) {
    //         $acl = $acl[0];
    //     }
    //     if (isset($ownerId)) {
    //         if ($user->getId() === $ownerId) {
    //             return true;
    //         }
    //     }
    //     $hasAdm = in_array('ROLE_ADMIN', $user->getRoles());
    //     if ($hasAdm) {
    //         return true;
    //     }
    //     if (!empty($orRole)) {
    //         if (is_array($orRole)) {
    //             foreach ($orRole as $_role) {
    //                 if (in_array($_role, $user->getRoles())) {
    //                     return true;
    //                 }
    //             }
    //         } else {
    //             if (in_array($orRole, $user->getRoles())) {
    //                 return true;
    //             }
    //         }
    //     }
    //     return AclPolicy::checkAcl($acl, $user->getAcl());
      return true;
    }

    public function isGrantedAcl($acl, $ownerId = null, $orRole = null)
    {
        if (is_array($acl)) {
            $acl = $acl[0];
        }
        if (!$this->checkAcl($acl, $ownerId, $orRole)) {
            throw new ExceptionAccessDeniedException(
                serialize([
                    'error' => 'authorization',
                    'message' => 'Access Denied'
                ])
            );
        }
    }

   
}
