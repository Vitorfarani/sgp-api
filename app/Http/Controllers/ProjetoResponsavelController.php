<?php

namespace App\Http\Controllers;

use App\Services\ProjetoResponsavelService;
use Illuminate\Http\Request;
use App\Interfaces\ControllerInterface;
use Exception;

class ProjetoResponsavelController extends BaseController implements ControllerInterface
{
    private $projetoResponsavelService;

    public function __construct(ProjetoResponsavelService $projetoResponsavelService)
    {
        $this->projetoResponsavelService = $projetoResponsavelService;
    }

    public function getAll(Request $request)
    {
        try {
            $filters = $this->bindFilters($request);
            $data = $this->projetoResponsavelService->getAll($filters);

            return $this->createApiResponse($data);
        } catch (\Throwable | \Exception $e) {
            return $this->createApiErrorResponse($e);
        }
    }

    public function store(Request $request)
    {   
        try {

            $store = $this->projetoResponsavelService->store($request->all());

            if($store['error']) return $this->createApiResponse($store, 422);
            
            return $this->createApiResponse(["message" => "Inserido com Sucesso.", "projeto_responsavel" => $store]);
        } catch (\Throwable | \Exception $e) {
            return $this->createApiErrorResponse($e);
        }
    }

    public function show($id)
    {
        try {
            
            $show = $this->projetoResponsavelService->show($id);

            if(!$show) throw new Exception("Não Encontrado.", 404);

            return $this->createApiResponse($show);

        } catch (\Throwable | \Exception $e) {
            return $this->createApiErrorResponse($e);
        }
    }

    public function update($id, Request $request)
    {
        try {
            
            $update = $this->projetoResponsavelService->update($id, $request->all());

            if($update['error']) return $this->createApiResponse($update, 422);
            
            return $this->createApiResponse(["message" => "Atualizado com Sucesso.", "projeto_responsavel" => $update]);
        } catch (\Throwable | \Exception $e) {
            return $this->createApiErrorResponse($e);
        }
    }

    public function delete($id)
    {
        try {
            
            $delete = $this->projetoResponsavelService->delete($id);
            if(!$delete) throw new Exception("Não foi Possível Excluir. Não encontrado.", 400);
            
            return $this->createApiResponse(["message" => "Removido com Sucesso."]);

        } catch (\Throwable | \Exception $e) {
            return $this->createApiErrorResponse($e);
        }
    }
}
