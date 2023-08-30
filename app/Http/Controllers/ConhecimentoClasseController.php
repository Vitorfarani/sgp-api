<?php

namespace App\Http\Controllers;

use App\Services\ConhecimentoClasseService;
use Laravel\Lumen\Routing\Controller;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use App\Interfaces\ControllerInterface;

class ConhecimentoClasseController extends Controller implements ControllerInterface
{
    private $conhecimentoClasseService;

    public function __construct(ConhecimentoClasseService $conhecimentoClasseService)
    {
        $this->conhecimentoClasseService = $conhecimentoClasseService;
    }

    public function getAll()
    {
        try {
            
            $data = $this->conhecimentoClasseService->getAll();
            
            if($data) return response()->json(["error"=> false, "msg" =>"", "conhecimento_classe" => $data], 200);

            return response()->json(["error" => true, "msg" => "Não há registros a serem exibidos.", "conhecimento_classe" => []], 404);

        } catch (\Throwable $th) {

            return response()->json(["error" => true, "msg" => $th->getMessage()], 500);
        }
    }

    public function store(Request $request)
    {   
        try {
            
            $store = $this->conhecimentoClasseService->store($request->all());
            
            if($store) return response()->json(["error" => false, "msg" => "Classe de Conhecimento Inserido com Sucesso.", "conhecimento_classe" => $store], 200);
            return false;

        } catch (\Throwable $th) {

            return response()->json(["error" => true, "msg" => $th->getMessage()], 500);
        }
    }

    public function show($id)
    {
        try {
            
            $show = $this->conhecimentoClasseService->show($id);
            
            if($show) return response()->json(["error" => false, "msg" => "", "conhecimento_classe" => $show], 200);

            return response()->json(["error" => true, "msg" => "Classe de Conhecimento não Encontrada.", "conhecimento_classe" => $show], 404);

        } catch (\Throwable $th) {

            return response()->json(["error" => true, "msg" => $th->getMessage()], 500);
        }
    }

    public function update($id, Request $request)
    {
        try {
            
            $update = $this->conhecimentoClasseService->update($id, $request->all());
            
            if($update) return response()->json(["error" => false, "msg" => "Classe de Conhecimento Atualizado com Sucesso.", "conhecimento_classe" => $update], 200);

            return response()->json(["error" => true, "msg" => "Não foi Possível Atualizar. Classe de Conhecimento não encontrada."], 404);


        } catch (\Throwable $th) {

            return response()->json(["error" => true, "msg" => $th->getMessage()], 500);
        }
    }

    public function delete($id)
    {
        try {
            
            $delete = $this->conhecimentoClasseService->delete($id, array());
            
            if($delete) return response()->json(["error" => false, "msg" => "Classe de Conhecimento Removida com Sucesso.", "conhecimento_classe" => $delete['id']], 200);

            return response()->json(["error" => true, "msg" => "Não foi Possível Excluir. Classe de Conhecimento não encontrada."], 404);


        } catch (\Throwable $th) {

            return response()->json(["error" => true, "msg" => $th->getMessage()], 500);
        }
    }
}
