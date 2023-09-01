<?php

namespace App\Http\Controllers;

use App\Services\ConhecimentoClasseService;
use Illuminate\Http\Request;
use App\Interfaces\ControllerInterface;
use Exception;

class ConhecimentoClasseController extends BaseController implements ControllerInterface
{
    private $conhecimentoClasseService;

    public function __construct(ConhecimentoClasseService $conhecimentoClasseService)
    {
        $this->conhecimentoClasseService = $conhecimentoClasseService;
    }

    public function getAll(Request $request)
    {
        try {
            $filters = $this->bindFilters($request);
            $data = $this->conhecimentoClasseService->getAll($filters);

            return $this->createApiResponse($data);
        } catch (\Throwable | \Exception $e) {
            return $this->createApiErrorResponse($e);
        }
    }

    public function store(Request $request)
    {   
        try {
            
            $store = $this->conhecimentoClasseService->store($request->all());

            if(!$store) throw new Exception("Falha no cadastro.", 400);
            
            return $this->createApiResponse(["message" => "Classe de Conhecimento Inserido com Sucesso.", "conhecimento_classe" => $store]);
        } catch (\Throwable | \Exception $e) {
            return $this->createApiErrorResponse($e);

        }
    }

    public function show($id)
    {
        try {
            
            $show = $this->conhecimentoClasseService->show($id);

            if(!$show) throw new Exception("Classe de Conhecimento não Encontrada.", 404);

            return $this->createApiResponse($show);

        } catch (\Throwable | \Exception $e) {
            return $this->createApiErrorResponse($e);
        }
    }

    public function update($id, Request $request)
    {
        try {
            
            $update = $this->conhecimentoClasseService->update($id, $request->all());

            if(!$update) throw new Exception("Falha na atualização.", 400);
            
            return $this->createApiResponse(["message" => "Classe de Conhecimento Atualizada com Sucesso.", "conhecimento_classe" => $update]);
        } catch (\Throwable | \Exception $e) {
            return $this->createApiErrorResponse($e);
        }
    }

    public function delete($id)
    {
        try {
            
            $delete = $this->conhecimentoClasseService->delete($id);
            if(!$delete) throw new Exception("Não foi Possível Excluir. Classe de Conhecimento não encontrada.", 400);
            
            return $this->createApiResponse(["message" => "Classe de Conhecimento Removida com Sucesso.", "cliente" => $delete]);

        } catch (\Throwable | \Exception $e) {
            return $this->createApiErrorResponse($e);
        }
    }
}
