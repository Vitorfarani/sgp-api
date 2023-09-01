<?php

namespace App\Http\Controllers;

use App\Services\ConhecimentoNivelService;
use Illuminate\Http\Request;
use App\Interfaces\ControllerInterface;

class ConhecimentoNivelController extends BaseController implements ControllerInterface
{
    private $conhecimentoNivelService;

    public function __construct(ConhecimentoNivelService $conhecimentoNivelService)
    {
        $this->conhecimentoNivelService = $conhecimentoNivelService;
    }

    public function getAll(Request $request)
    {
        $data = $this->conhecimentoNivelService->getAll();
        return response()->json(["conhecimento_nivel" => $data], 200);
    }

    public function store(Request $request)
    {   
        try {
            
            $store = $this->conhecimentoNivelService->store($request->all());
            
            if($store) return response()->json(["error" => false, "msg" => "Nívelde Conhecimento Inserido com Sucesso.", "conhecimento_nivel" => $store], 200);
            return false;

        } catch (\Throwable $th) {

            return response()->json(["error" => true, "msg" => $th->getMessage()], 500);
        }
    }

    public function show($id)
    {
        try {
            
            $show = $this->conhecimentoNivelService->show($id);
            
            if($show) return response()->json(["error" => false, "msg" => "", "conhecimento_nivel" => $show], 200);

            return response()->json(["error" => true, "msg" => "Nível de Conhecimento Não Encontrado.", "conhecimento_nivel" => $show], 404);

        } catch (\Throwable $th) {

            return response()->json(["error" => true, "msg" => $th->getMessage()], 500);
        }
    }

    public function update($id, Request $request)
    {
        try {
            
            $update = $this->conhecimentoNivelService->update($id, $request->all());
            
            if($update) return response()->json(["error" => false, "msg" => "Nível de Conhecimento Atualizado com Sucesso.", "conhecimento_nivel" => $update['id']], 200);

            return response()->json(["error" => true, "msg" => "Não foi Possível Atualizar. Nível de Conhecimento não encontrado."], 404);


        } catch (\Throwable $th) {

            return response()->json(["error" => true, "msg" => $th->getMessage()], 500);
        }
    }

    public function delete($id)
    {
        try {
            
            $delete = $this->conhecimentoNivelService->delete($id, array());
            
            if($delete) return response()->json(["error" => false, "msg" => "Nível de Conhecimento Removido com Sucesso.", "conhecimento_nivel" => $delete['id']], 200);

            return response()->json(["error" => true, "msg" => "Não foi Possível Excluir. Nível de Conhecimento não encontrado."], 404);


        } catch (\Throwable $th) {

            return response()->json(["error" => true, "msg" => $th->getMessage()], 500);
        }
    }
}
