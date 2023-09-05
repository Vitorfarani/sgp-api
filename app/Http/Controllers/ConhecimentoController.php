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

    public function getAllSimple()
    {
        try {
            $data = $this->conhecimentoService->getAllSimple();

            return $this->createApiResponse($data);
        } catch (\Throwable | \Exception $e) {
            return $this->createApiErrorResponse($e);
        }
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

            if($store['error']) return $this->createApiResponse($store, 422);
            
            return $this->createApiResponse(["message" => "Conhecimento Inserido com Sucesso.", "conhecimento" => $store], 200);
        } catch (\Throwable | \Exception $e) {
            return $this->createApiErrorResponse($e);

        }
    }

    public function show($id)
    {
        try {
            
            $show = $this->conhecimentoService->show($id);

            if(!$show) throw new Exception("Conhecimento não Encontrado.", 404);

            return $this->createApiResponse($show);

        } catch (\Throwable | \Exception $e) {
            return $this->createApiErrorResponse($e);
        }
    }

    public function update($id, Request $request)
    {
        try {
            
            $update = $this->conhecimentoService->update($id, $request->all());

            if($update['error']) return $this->createApiResponse($update, 422);
            
            return $this->createApiResponse(["message" => "Conhecimento Atualizado com Sucesso.", "conhecimento" => $update]);
        } catch (\Throwable | \Exception $e) {
            return $this->createApiErrorResponse($e);
        }
    }

    public function delete($id)
    {
        try {
            
            $delete = $this->conhecimentoService->delete($id);
            if(!$delete) throw new Exception("Não foi Possível Excluir. Conhecimento não encontrado.", 400);
            
            return $this->createApiResponse(["message" => "Conhecimento Removido com Sucesso."]);

        } catch (\Throwable | \Exception $e) {
            return $this->createApiErrorResponse($e);
        }
    }
}
