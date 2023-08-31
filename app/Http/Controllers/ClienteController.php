<?php

namespace App\Http\Controllers;

use App\Services\ClienteService;
use Laravel\Lumen\Routing\Controller;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use App\Interfaces\ControllerInterface;

class ClienteController extends Controller implements ControllerInterface
{
    private $clienteService;

    public function __construct(ClienteService $clienteService)
    {
        $this->clienteService = $clienteService;
    }

    public function getAll(Request $request)
    {
        $data = $this->clienteService->getAll();
        return response()->json(["cliente" => $data], 200);
    }

    public function store(Request $request)
    {   
        try {
            
            $store = $this->clienteService->store($request->all());
            
            if($store) return response()->json(["error" => false, "msg" => "Cliente Inserido com Sucesso.", "cliente" => $store], 200);
            return false;

        } catch (\Throwable $th) {

            return response()->json(["error" => true, "msg" => $th->getMessage()], 500);
        }
    }

    public function show($id)
    {
        try {
            
            $show = $this->clienteService->show($id);
            
            if($show) return response()->json(["error" => false, "msg" => "", "cliente" => $show], 200);

            return response()->json(["error" => true, "msg" => "Cliente Não Encontrado.", "cliente" => $show], 404);;

        } catch (\Throwable $th) {

            return response()->json(["error" => true, "msg" => $th->getMessage()], 500);
        }
    }

    public function update($id, Request $request)
    {
        try {
            
            $update = $this->clienteService->update($id, $request->all());
            
            if($update) return response()->json(["error" => false, "msg" => "Cliente Atualizado com Sucesso.", "cliente" => $update], 200);

            return response()->json(["error" => true, "msg" => "Não foi Possível Atualizar. Cliente não encontrado."], 404);


        } catch (\Throwable $th) {

            return response()->json(["error" => true, "msg" => $th->getMessage()], 500);
        }
    }

    public function delete($id)
    {
        try {
            
            $delete = $this->clienteService->delete($id, array());
            
            if($delete) return response()->json(["error" => false, "msg" => "Cliente Removido com Sucesso.", "cliente" => $delete['id']], 200);

            return response()->json(["error" => true, "msg" => "Não foi Possível Excluir. Cliente não encontrado."], 404);


        } catch (\Throwable $th) {

            return response()->json(["error" => true, "msg" => $th->getMessage()], 500);
        }
    }
}
