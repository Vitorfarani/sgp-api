<?php

namespace App\Http\Controllers;

use App\Services\ProjetoSetorService;
use Illuminate\Http\Request;
use App\Interfaces\ControllerInterface;
use Exception;

class ProjetoSetorController extends BaseController implements ControllerInterface
{
    private $projetoSetorService;

    public function __construct(ProjetoSetorService $projetoSetorService)
    {
        $this->projetoSetorService = $projetoSetorService;
    }

    public function getAll(Request $request)
    {
        try {
            $filters = $this->bindFilters($request);
            $data = $this->projetoSetorService->getAll($filters);

            return $this->createApiResponse($data);
        } catch (\Throwable | \Exception $e) {
            return $this->createApiErrorResponse($e);
        }
    }

    public function store(Request $request)
    {   
        try {

            $store = $this->projetoSetorService->store($request->all());

            if($store['error']) return $this->createApiResponse($store, 422);
            
            return $this->createApiResponse(["message" => "Inserido com Sucesso.", "projeto_setor" => $store], 200);
        } catch (\Throwable | \Exception $e) {
            return $this->createApiErrorResponse($e);
        }
    }

    public function show($id)
    {
        try {
            
            $show = $this->projetoSetorService->show($id);

            if(!$show) throw new Exception("Projeto não Encontrado.", 404);

            return $this->createApiResponse($show);

        } catch (\Throwable | \Exception $e) {
            return $this->createApiErrorResponse($e);
        }
    }

    public function update($id, Request $request)
    {
        try {
            
            $update = $this->projetoSetorService->update($id, $request->all());

            if($update['error']) return $this->createApiResponse($update, 422);
            
            return $this->createApiResponse(["message" => "Projeto Atualizado com Sucesso.", "projeto_setor" => $update]);
        } catch (\Throwable | \Exception $e) {
            return $this->createApiErrorResponse($e);
        }
    }

    public function delete($id)
    {
        try {
            
            $delete = $this->projetoSetorService->delete($id);
            if(!$delete) throw new Exception("Não foi Possível Excluir. Projeto não encontrado.", 400);
            
            return $this->createApiResponse(["message" => "Removido com Sucesso."]);

        } catch (\Throwable | \Exception $e) {
            return $this->createApiErrorResponse($e);
        }
    }
}
