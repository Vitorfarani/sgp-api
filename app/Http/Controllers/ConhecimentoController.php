<?php

namespace App\Http\Controllers;

use App\Services\ConhecimentoService;
use Illuminate\Http\Request;
use App\Interfaces\ControllerInterface;

class ConhecimentoController extends BaseController implements ControllerInterface
{
    private $conhecimentoService;

    public function __construct(ConhecimentoService $conhecimentoService)
    {
        $this->conhecimentoService = $conhecimentoService;
    }

    public function getAll()
    {
        try {
            
            $data = $this->conhecimentoService->getAll();
            
            if($data) return response()->json(["error"=> false, "msg" =>"", "conhecimento" => $data], 200);

            return response()->json(["error" => true, "msg" => "Não há registros a serem exibidos.", "conhecimento" => []], 404);

        } catch (\Throwable $th) {

            return response()->json(["error" => true, "msg" => $th->getMessage()], 500);
        }
    }

    public function store(Request $request)
    {   
        try {
            
            $store = $this->conhecimentoService->store($request->all());
            
            if($store) return response()->json(["error" => false, "msg" => "Conhecimento Inserido com Sucesso.", "conhecimento" => $store], 200);
            return false;

        } catch (\Throwable $th) {

            return response()->json(["error" => true, "msg" => $th->getMessage()], 500);
        }
    }

    public function show($id)
    {
        try {
            
            $show = $this->conhecimentoService->show($id);
            
            if($show) return response()->json(["error" => false, "msg" => "", "conhecimento" => $show], 200);

            return response()->json(["error" => true, "msg" => "Conhecimento não Encontrado.", "conhecimento" => $show], 404);

        } catch (\Throwable $th) {

            return response()->json(["error" => true, "msg" => $th->getMessage()], 500);
        }
    }

    public function update($id, Request $request)
    {
        try {
            
            $update = $this->conhecimentoService->update($id, $request->all());
            
            if($update) return response()->json(["error" => false, "msg" => "Conhecimento Atualizado com Sucesso.", "conhecimento" => $update], 200);

            return response()->json(["error" => true, "msg" => "Não foi Possível Atualizar. Conhecimento não encontrado."], 404);


        } catch (\Throwable $th) {

            return response()->json(["error" => true, "msg" => $th->getMessage()], 500);
        }
    }

    public function delete($id)
    {
        try {
            
            $delete = $this->conhecimentoService->delete($id, array());
            
            if($delete) return response()->json(["error" => false, "msg" => "Conhecimento Removido com Sucesso.", "conhecimento" => $delete['id']], 200);

            return response()->json(["error" => true, "msg" => "Não foi Possível Excluir. Conhecimento não encontrado."], 404);


        } catch (\Throwable $th) {

            return response()->json(["error" => true, "msg" => $th->getMessage()], 500);
        }
    }
}
