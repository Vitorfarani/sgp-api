<?php

namespace App\Http\Controllers;

use Laravel\Lumen\Routing\Controller;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use App\Interfaces\ControllerInterface;
use App\Services\ClienteService;
use Exception;

class ClienteController extends BaseController implements ControllerInterface
{
    private $clienteService;

    public function __construct(ClienteService $clienteService)
    {
        $this->clienteService = $clienteService;
    }

    public function getAll(Request $request)
    {
        try {
         
            $data = $this->clienteService->getAll();

            return $this->createApiResponse($data);
        } catch (\Throwable | \Exception $e) {
            return $this->createApiErrorResponse($e);
        }
    }

    public function store(Request $request)
    {   
        try {
            
            $store = $this->clienteService->store($request->all());

            if(!$store) throw new Exception("Falha no cadastro.", 400);
            
            return $this->createApiResponse(["message" => "Cliente Inserido com Sucesso.", "cliente" => $store]);
        } catch (\Throwable | \Exception $e) {
            return $this->createApiErrorResponse($e);

        }
    }

    public function show($id)
    {
        try {
            
            $show = $this->clienteService->show($id);

            if(!$show) throw new Exception("Cliente não encontrado.", 404);

            return $this->createApiResponse($show);

        } catch (\Throwable | \Exception $e) {
            return $this->createApiErrorResponse($e);
        }
    }

    public function update($id, Request $request)
    {
        try {
            
            $update = $this->clienteService->update($id, $request->all());

            if(!$update) throw new Exception("Falha na atualização.", 400);
            
            return $this->createApiResponse(["message" => "Cliente Atualizado com Sucesso.", "cliente" => $update]);
        } catch (\Throwable | \Exception $e) {
            return $this->createApiErrorResponse($e);
        }
    }

    public function delete($id)
    {
        try {
            
            $delete = $this->clienteService->delete($id);
            
            if(!$delete) throw new Exception("Não foi possível excluir esse cliente", 400);
            
            return $this->createApiResponse(["message" => "Cliente excluído com Sucesso.", "cliente" => $delete]);

        } catch (\Throwable | \Exception $e) {
            return $this->createApiErrorResponse($e);
        }
    }
}
