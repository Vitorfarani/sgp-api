<?php

namespace App\Http\Controllers;

use App\Services\ColaboradorService;
use Laravel\Lumen\Routing\Controller;
use Illuminate\Http\Request;
use App\Interfaces\ControllerInterface;

class ColaboradorController extends BaseController implements ControllerInterface
{
    private $colaboradorService;

    public function __construct(ColaboradorService $colaboradorService)
    {
        $this->colaboradorService = $colaboradorService;
    }


    public function getAllSimple()
    {
        try {
            $data = $this->colaboradorService->getAllSimple();

            return $this->createApiResponse($data);
        } catch (\Throwable | \Exception $e) {
            return $this->createApiErrorResponse($e);
        }
    }

    public function getAll(Request $request)
    {
        try {
            $filters = $this->bindFilters($request);
            $data = $this->colaboradorService->getAll($filters);

            return $this->createApiResponse($data);
        } catch (\Throwable | \Exception $e) {
            return $this->createApiErrorResponse($e);
        }
    }



    public function store(Request $request)
    {
        try {

            $store = $this->colaboradorService->store($request->all());

            if ($store['error'])
                return $this->createApiResponse($store, 422);

            return $this->createApiResponse(["message" => "Colaborador Inserido com Sucesso.", "colaborador" => $store], 200);

        } catch (\Throwable | \Exception $e) {
            return $this->createApiErrorResponse($e);
        }
    }
    public function show($id)
    {
        try {

            $show = $this->colaboradorService->show($id);

            if (!$show)
                throw new Exception("Colaborador não encontrado.", 404);

            return $this->createApiResponse($show);

        } catch (\Throwable | \Exception $e) {
            return $this->createApiErrorResponse($e);
        }
    }



    public function update($id, Request $request)
    {
        try {

            $update = $this->colaboradorService->update($id, $request->all());

            if ($update['error'])
                return $this->createApiResponse($update, 422);

            return $this->createApiResponse(["message" => "Colaborador Atualizado com Sucesso.", "colaborador" => $update]);

        } catch (\Throwable | \Exception $e) {
            return $this->createApiErrorResponse($e);
        }
    }



    public function delete($id)
    {
        try {

            $delete = $this->colaboradorService->delete($id);
            if (!$delete)
                throw new Exception("Não foi possível excluir esse colaborador", 400);

            return $this->createApiResponse(["message" => "Colaborador excluído com Sucesso.", "colaborador" => $delete]);

        } catch (\Throwable | \Exception $e) {
            return $this->createApiErrorResponse($e);
        }
    }


}