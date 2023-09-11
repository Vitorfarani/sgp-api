<?php

namespace App\Http\Controllers;

use App\Services\EmpresaService;
use Illuminate\Http\Request;
use App\Interfaces\ControllerInterface;
use Exception;

class EmpresaController extends BaseController implements ControllerInterface
{
    private $empresaService;

    public function __construct(EmpresaService $empresaService)
    {
        $this->empresaService = $empresaService;
    }

    public function getAll(Request $request)
    {
        try {
            $filters = $this->bindFilters($request);
            $data = $this->empresaService->getAll($filters);

            return $this->createApiResponse($data);
        } catch (\Throwable | \Exception $e) {
            return $this->createApiErrorResponse($e);
        }
    }

    public function store(Request $request)
    {   
        try {
            
            $store = $this->empresaService->store($request->all());

            if($store['error']) return $this->createApiResponse($store, 422);
            
            return $this->createApiResponse(["message" => "Empresa Inserida com Sucesso.", "empresa" => $store]);

        } catch (\Throwable | \Exception $e) {
            return $this->createApiErrorResponse($e);
        }
    }

    public function show($id)
    {
        try {
            
            $show = $this->empresaService->show($id);

            if(!$show) throw new Exception("Empresa não encontrada.", 404);

            return $this->createApiResponse($show);

        } catch (\Throwable | \Exception $e) {
            return $this->createApiErrorResponse($e);
        }
    }

    public function update($id, Request $request)
    {
        try {
            
            $update = $this->empresaService->update($id, $request->all());
            
            if($update['error']) return $this->createApiResponse($update, 422);
            
            return $this->createApiResponse(["message" => "Empresa Atualizada com Sucesso.", "empresa" => $update]);

        } catch (\Throwable | \Exception $e) {
            return $this->createApiErrorResponse($e);
        }
    }

    public function delete($id)
    {
        try {
            
            $delete = $this->empresaService->delete($id);
            if(!$delete) throw new Exception("Não foi possível excluir. Não encontrado.", 400);
            
            return $this->createApiResponse(["message" => "Empresa excluída com Sucesso.", "empresa" => $delete]);

        } catch (\Throwable | \Exception $e) {
            return $this->createApiErrorResponse($e);
        }
    }
}
