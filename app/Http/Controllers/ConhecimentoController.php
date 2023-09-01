<?php

namespace App\Http\Controllers;

use App\Services\ConhecimentoService;
use Illuminate\Http\Request;
use App\Interfaces\ControllerInterface;
use Exception;

class ConhecimentoController extends BaseController implements ControllerInterface
{
    private $conhecimentoService;

    public function __construct(ConhecimentoService $conhecimentoService)
    {
        $this->conhecimentoService = $conhecimentoService;
    }

    public function getAll(Request $request)
    {
        try {
            $filters = $this->bindFilters($request);
            $data = $this->conhecimentoService->getAll($filters);
            
            return $this->createApiResponse($data);
        } catch (\Throwable | \Exception $e) {
            return $this->createApiErrorResponse($e);
        }
    }

    public function store(Request $request)
    {   
        try {
            
            $store = $this->conhecimentoService->store($request->all());

            if(!$store) throw new Exception("Falha no cadastro.", 400);
            
            return $this->createApiResponse(["message" => "Conhecimento Inserido com Sucesso.", "conhecimento" => $store]);
        } catch (\Throwable | \Exception $e) {
            return $this->createApiErrorResponse($e);
        }
    }

    public function show($id)
    {
        try {
            
            $show = $this->conhecimentoService->show($id);

            if(!$show) throw new Exception("Conhecimento não encontrado.", 404);

            return $this->createApiResponse($show);

        } catch (\Throwable | \Exception $e) {
            return $this->createApiErrorResponse($e);
        }
    }

    public function update($id, Request $request)
    {
        try {
            
            $update = $this->conhecimentoService->update($id, $request->all());

            if(!$update) throw new Exception("Falha na atualização.", 400);
            
            return $this->createApiResponse(["message" => "Conhecimento Atualizado com Sucesso.", "conhecimento" => $update]);
        } catch (\Throwable | \Exception $e) {
            return $this->createApiErrorResponse($e);
        }
    }

    public function delete($id)
    {
        try {
            
            $delete = $this->conhecimentoService->delete($id);
            
            if(!$delete) throw new Exception("Não foi possível excluir esse conhecimento", 400);
            
            return $this->createApiResponse(["message" => "Conhecimento excluído com Sucesso."]);

        } catch (\Throwable | \Exception $e) {
            return $this->createApiErrorResponse($e);
        }
    }
}
