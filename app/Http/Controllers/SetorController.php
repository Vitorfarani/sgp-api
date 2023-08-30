<?php

namespace App\Http\Controllers;

use App\Services\SetorService;
use Laravel\Lumen\Routing\Controller;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use App\Interfaces\ControllerInterface;

class SetorController extends Controller implements ControllerInterface
{
    private $setorService;

    public function __construct(SetorService $setorService)
    {
        $this->setorService = $setorService;
    }

    public function getAll()
    {
        try {
            
            $data = $this->setorService->getAll();
            
            if($data) return response()->json(["error"=> false, "msg" =>"", "setor" => $data], 200);

            return response()->json(["error" => true, "msg" => "Não há registros a serem exibidos.", "setor" => []], 404);

        } catch (\Throwable $th) {

            return response()->json(["error" => true, "msg" => $th->getMessage()], 500);
        }
    }

    public function store(Request $request)
    {   
        try {
            
            $store = $this->setorService->store($request->all());
            
            if($store) return response()->json(["error" => false, "msg" => "Setor Inserido com Sucesso.", "setor" => $store], 200);
            return false;

        } catch (\Throwable $th) {

            return response()->json(["error" => true, "msg" => $th->getMessage()], 500);
        }
    }

    public function show($id)
    {
        try {
            
            $show = $this->setorService->show($id);
            
            if($show) return response()->json(["error" => false, "msg" => "", "setor" => $show], 200);

            return response()->json(["error" => true, "msg" => "Setor Não Encontrado.", "setor" => $show], 404);;

        } catch (\Throwable $th) {

            return response()->json(["error" => true, "msg" => $th->getMessage()], 500);
        }
    }

    public function update($id, Request $request)
    {
        try {
            
            $update = $this->setorService->update($id, $request->all());
            
            if($update) return response()->json(["error" => false, "msg" => "Setor Atualizado com Sucesso.", "setor" => $update], 200);

            return response()->json(["error" => true, "msg" => "Não foi Possível Atualizar. Setor não encontrado."], 404);


        } catch (\Throwable $th) {

            return response()->json(["error" => true, "msg" => $th->getMessage()], 500);
        }
    }

    public function delete($id)
    {
        try {
            
            $delete = $this->setorService->delete($id, array());
            
            if($delete) return response()->json(["error" => false, "msg" => "Setor Removido com Sucesso.", "setor" => $delete['id']], 200);

            return response()->json(["error" => true, "msg" => "Não foi Possível Excluir. Setor não encontrado."], 404);


        } catch (\Throwable $th) {

            return response()->json(["error" => true, "msg" => $th->getMessage()], 500);
        }
    }
}
