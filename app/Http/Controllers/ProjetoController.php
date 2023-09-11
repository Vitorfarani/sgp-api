<?php

namespace App\Http\Controllers;

use App\Services\ProjetoService;
use Illuminate\Http\Request;
use App\Interfaces\ControllerInterface;
use Exception;

class ProjetoController extends BaseController implements ControllerInterface
{
    private $projetoService;

    public function __construct(ProjetoService $projetoService)
    {
        $this->projetoService = $projetoService;
    }

    public function getAll(Request $request)
    {
        try {
            $filters = $this->bindFilters($request);
            $data = $this->projetoService->getAll($filters);

            return $this->createApiResponse($data);
        } catch (\Throwable | \Exception $e) {
            return $this->createApiErrorResponse($e);
        }
    }

    public function store(Request $request)
    {   
        try {

            $store = $this->projetoService->store($request->all());

            if($store['error']) return $this->createApiResponse($store, 422);
            
            return $this->createApiResponse(["message" => "Projeto Inserido com Sucesso.", "projeto" => $store], 200);
        } catch (\Throwable | \Exception $e) {
            return $this->createApiErrorResponse($e);
        }
    }

    public function show($id)
    {
        try {
            
            $show = $this->projetoService->show($id);

            if(!$show) throw new Exception("Projeto não Encontrado.", 404);

            return $this->createApiResponse($show);

        } catch (\Throwable | \Exception $e) {
            return $this->createApiErrorResponse($e);
        }
    }

    public function update($id, Request $request)
    {
        try {
            
            $update = $this->projetoService->update($id, $request->all());

            if($update['error']) return $this->createApiResponse($update, 422);
            
            return $this->createApiResponse(["message" => "Projeto Atualizado com Sucesso.", "projeto" => $update]);
        } catch (\Throwable | \Exception $e) {
            return $this->createApiErrorResponse($e);
        }
    }

    public function delete($id)
    {
        try {
            
            $delete = $this->projetoService->delete($id);
            if(!$delete) throw new Exception("Não foi Possível Excluir. Projeto não encontrado.", 400);
            
            return $this->createApiResponse(["message" => "Projeto Removido com Sucesso."]);

        } catch (\Throwable | \Exception $e) {
            return $this->createApiErrorResponse($e);
        }
    }
}
