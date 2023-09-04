<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Laravel\Lumen\Routing\Controller;
use Symfony\Component\HttpFoundation\File\Exception\AccessDeniedException as ExceptionAccessDeniedException;

abstract class BaseController extends Controller 
{
    const MAX_RESULT_LIMIT = 200;
    const MIN_RESULT_LIMIT = 20;
    const VALID_STATUS_CODE = ["100","101","200","201","202","203","204","205","206",
    "300","301","302","303","304","305","306","307",
    "400","401","402","403","404","405","406","407","408","409","410","411","412","413","414","415","416","417","422",
    "500","501","502","503","504","505"];
    
    const NAO_ENCONTRADO = "Objeto não encontrado";
    const METODO_NAO_DISPONIVEL = "Médodo não disponível para esta rota";
    protected $user;
 
    public function __construct()
    {
        $this->user = auth()->user();
    }


    /*
     * Cria uma resposta HTTP para a API
     * @return Response
    */
    protected function createApiResponse($data, $statusCode = 200)
    {
        return new Response($data, $this->validateStatusCode($statusCode) , ['Content-Type' => 'application/json']);
    }
    /*
     * Cria uma resposta HTTP para a API
     * @return Response
    */
    protected function createApiErrorResponse($error)
    {   
        return new Response(['type' => 'Error', 'message' => $error->getMessage()],  $this->validateStatusCode($error->getCode()), ['Content-Type' => 'application/json']);
    }

    protected function validateStatusCode($code) {
        
        return in_array($code, self::VALID_STATUS_CODE) ? $code : 500;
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


    public static $IMAGE_TYPES = array('jpg', 'png', 'jpeg', 'gif');

    public function bindFilters(Request $request, array $moreFilters = [])
    {
        $filters = [];
        foreach ($moreFilters as $field) {
            if($request->has($field))
            $filters[$field] = $request->get($field);
        }

        if ($request->has('search')) {
            $filters['search'] = $request->get('search');
        }
        if ($request->has('selectedRows')) {
            $filters['selectedRows'] = $request->get('selectedRows');
        }
        if ($request->has('active')) {
            $filters['active'] = $request->get('active');
        }
        if ($request->has('status')) {
            $filters['status'] = $request->get('status');
        }
        
        if ($request->has('perPage')) {
            $perPage = intval($request->get('perPage'));
            $filters['perPage'] = $perPage <= self::MAX_RESULT_LIMIT ? $perPage : self::MAX_RESULT_LIMIT;
        } else {
            $filters['perPage'] = self::MIN_RESULT_LIMIT;
        }

        if ($request->has('sortedColumn')) {
            $filters['sortedColumn'] = $request->get('sortedColumn');
        }
        if ($request->has('sortOrder')) {
            $filters['sortOrder'] = $request->get('sortOrder');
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
   

