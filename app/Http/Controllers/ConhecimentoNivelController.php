<?php

namespace App\Http\Controllers;

use App\Services\ConhecimentoNivelService;
use Illuminate\Http\Request;
use App\Interfaces\ControllerInterface;
use Exception;

class ConhecimentoNivelController extends BaseController implements ControllerInterface
{
    private $conhecimentoNivelService;

    public function __construct(ConhecimentoNivelService $conhecimentoNivelService)
    {
        $this->conhecimentoNivelService = $conhecimentoNivelService;
    }

    public function getAllSimple()
    {
        try {
            $data = $this->conhecimentoNivelService->getAllSimple();

            return $this->createApiResponse($data);
        } catch (\Throwable | \Exception $e) {
            return $this->createApiErrorResponse($e);
        }
    }

    public function getAll(Request $request)
    {
        try {

            $filters = $this->bindFilters($request);
            $data = $this->conhecimentoNivelService->getAll($filters);

            return $this->createApiResponse($data);

        } catch (\Throwable | \Exception $e) {
            return $this->createApiErrorResponse($e);
        }
    }

    public function store(Request $request)
    {
        try {

            $store = $this->conhecimentoNivelService->store($request->all());

            if ($store['error']) return $this->createApiResponse($store, 422);

            return $this->createApiResponse(["message" => "Nível de Conhecimento Inserido com Sucesso.", "conhecimento_nivel" => $store], 200);
        } catch (\Throwable | \Exception $e) {
            return $this->createApiErrorResponse($e);
        }
    }

    public function show($id)
    {
        try {

            $show = $this->conhecimentoNivelService->show($id);

            if (!$show) throw new Exception("Nível de Conhecimento não Encontrado.", 404);

            return $this->createApiResponse($show);
        } catch (\Throwable | \Exception $e) {
            return $this->createApiErrorResponse($e);
        }
    }

    public function update($id, Request $request)
    {
        try {

            $update = $this->conhecimentoNivelService->update($id, $request->all());

            if ($update['error']) return $this->createApiResponse($update, 422);

            return $this->createApiResponse(["message" => "Nível de Conhecimento Atualizado com Sucesso.", "conhecimento_nivel" => $update]);
        } catch (\Throwable | \Exception $e) {
            return $this->createApiErrorResponse($e);
        }
    }

    public function delete($id)
    {   
        try {

            $delete = $this->conhecimentoNivelService->delete($id);
            if (!$delete) throw new Exception("Não foi Possível Excluir. Nível de Conhecimento não encontrado.", 400);

            return $this->createApiResponse(["message" => "Nível de Conhecimento Removido com Sucesso."]);
        } catch (\Throwable | \Exception $e) {
            return $this->createApiErrorResponse($e);
        }
    }
}
