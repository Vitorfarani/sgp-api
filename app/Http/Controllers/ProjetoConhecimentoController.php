<?php

namespace App\Http\Controllers;

use App\Services\ProjetoConhecimentoService;
use Illuminate\Http\Request;
use App\Interfaces\ControllerInterface;
use Exception;

class ProjetoConhecimentoController extends BaseController implements ControllerInterface
{
    private $projetoConhecimentoService;

    public function __construct(ProjetoConhecimentoService $projetoConhecimentoService)
    {
        $this->projetoConhecimentoService = $projetoConhecimentoService;
    }

    public function getAll(Request $request)
    {
        try {
            $filters = $this->bindFilters($request);
            $data = $this->projetoConhecimentoService->getAll($filters);

            return $this->createApiResponse($data);
        } catch (\Throwable | \Exception $e) {
            return $this->createApiErrorResponse($e);
        }
    }

    public function store(Request $request)
    {   
        try {

            $store = $this->projetoConhecimentoService->store($request->all());

            if($store['error']) return $this->createApiResponse($store, 422);
            
            return $this->createApiResponse(["message" => "Inserido com Sucesso.", "projeto_conhecimento" => $store], 200);
        } catch (\Throwable | \Exception $e) {
            return $this->createApiErrorResponse($e);
        }
    }

    public function show($id)
    {
        try {
            
            $show = $this->projetoConhecimentoService->show($id);

            if(!$show) throw new Exception("Não Encontrado.", 404);

            return $this->createApiResponse($show);

        } catch (\Throwable | \Exception $e) {
            return $this->createApiErrorResponse($e);
        }
    }

    public function update($id, Request $request)
    {
        try {
            
            $update = $this->projetoConhecimentoService->update($id, $request->all());

            if($update['error']) return $this->createApiResponse($update, 422);
            
            return $this->createApiResponse(["message" => "Atualizado com Sucesso.", "projeto_conhecimento" => $update]);
        } catch (\Throwable | \Exception $e) {
            return $this->createApiErrorResponse($e);
        }
    }

    public function delete($id)
    {
        try {
            
            $delete = $this->projetoConhecimentoService->delete($id);
            if(!$delete) throw new Exception("Não foi Possível Excluir. Não encontrado.", 400);
            
            return $this->createApiResponse(["message" => "Removido com Sucesso."]);

        } catch (\Throwable | \Exception $e) {
            return $this->createApiErrorResponse($e);
        }
    }
}
