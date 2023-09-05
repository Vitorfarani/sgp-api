<?php

namespace App\Http\Controllers;

use App\Services\SetorService;
use Laravel\Lumen\Routing\Controller;
use Illuminate\Http\Request;
use App\Interfaces\ControllerInterface;

class SetorController extends BaseController implements ControllerInterface
{
    private $setorService;

    public function __construct(SetorService $setorService)
    {
        $this->setorService = $setorService;
    }


    public function getAllSimple()
    {
        try {
            $data = $this->setorService->getAllSimple();

            return $this->createApiResponse($data);
        } catch (\Throwable | \Exception $e) {
            return $this->createApiErrorResponse($e);
        }
    }

    public function getAll(Request $request)
    {
        try {
            $filters = $this->bindFilters($request);
            $data = $this->setorService->getAll($filters);

            return $this->createApiResponse($data);
        } catch (\Throwable | \Exception $e) {
            return $this->createApiErrorResponse($e);
        }
    }



    public function store(Request $request)
    {
        try {

            $store = $this->setorService->store($request->all());

            if ($store['error'])
                return $this->createApiResponse($store, 422);

            return $this->createApiResponse(["message" => "Setor Inserido com Sucesso.", "setor" => $store], 200);

        } catch (\Throwable | \Exception $e) {
            return $this->createApiErrorResponse($e);
        }
    }
    public function show($id)
    {
        try {

            $show = $this->setorService->show($id);

            if (!$show)
                throw new Exception("Setor não encontrado.", 404);

            return $this->createApiResponse($show);

        } catch (\Throwable | \Exception $e) {
            return $this->createApiErrorResponse($e);
        }
    }



    public function update($id, Request $request)
    {
        try {

            $update = $this->setorService->update($id, $request->all());

            if ($update['error'])
                return $this->createApiResponse($update, 422);

            return $this->createApiResponse(["message" => "Setor Atualizado com Sucesso.", "setor" => $update]);

        } catch (\Throwable | \Exception $e) {
            return $this->createApiErrorResponse($e);
        }
    }



    public function delete($id)
    {
        try {

            $delete = $this->setorService->delete($id);
            if (!$delete)
                throw new Exception("Não foi possível excluir esse setor", 400);

            return $this->createApiResponse(["message" => "Setor excluído com Sucesso.", "setor" => $delete]);

        } catch (\Throwable | \Exception $e) {
            return $this->createApiErrorResponse($e);
        }
    }


}