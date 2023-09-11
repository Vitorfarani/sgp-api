<?php

namespace App\Http\Controllers;

use App\Services\ProjetoFaseService;
use Illuminate\Http\Request;
use App\Interfaces\ControllerInterface;
use Exception;

class ProjetoFaseController extends BaseController implements ControllerInterface
{
    private $projetoFaseService;

    public function __construct(ProjetoFaseService $projetoFaseService)
    {
        $this->projetoFaseService = $projetoFaseService;
    }

    public function getAll(Request $request)
    {
        try {
            $filters = $this->bindFilters($request);
            $data = $this->projetoFaseService->getAll($filters);

            return $this->createApiResponse($data);
        } catch (\Throwable | \Exception $e) {
            return $this->createApiErrorResponse($e);
        }
    }

    public function store(Request $request)
    {   
        try {
            
            $store = $this->projetoFaseService->store($request->all());

            if($store['error']) return $this->createApiResponse($store, 422);
            
            return $this->createApiResponse(["message" => "Inserido com Sucesso.", "projeto_fase" => $store]);

        } catch (\Throwable | \Exception $e) {
            return $this->createApiErrorResponse($e);
        }
    }

    public function show($id)
    {
        try {
            
            $show = $this->projetoFaseService->show($id);

            if(!$show) throw new Exception("Não encontrado.", 404);

            return $this->createApiResponse($show);

        } catch (\Throwable | \Exception $e) {
            return $this->createApiErrorResponse($e);
        }
    }

    public function update($id, Request $request)
    {
        try {
            
            $update = $this->projetoFaseService->update($id, $request->all());
            
            if($update['error']) return $this->createApiResponse($update, 422);
            
            return $this->createApiResponse(["message" => "Atualizado com Sucesso.", "projeto_fase" => $update]);

        } catch (\Throwable | \Exception $e) {
            return $this->createApiErrorResponse($e);
        }
    }

    public function delete($id)
    {
        try {
            
            $delete = $this->projetoFaseService->delete($id);
            if(!$delete) throw new Exception("Não foi possível excluir. Não encontrado.", 400);
            
            return $this->createApiResponse(["message" => "Excluído com Sucesso.", "projeto_fase" => $delete]);

        } catch (\Throwable | \Exception $e) {
            return $this->createApiErrorResponse($e);
        }
    }
}
