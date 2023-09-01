<?php

namespace App\Http\Controllers;

use App\Services\EmpresaService;
use Laravel\Lumen\Routing\Controller;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use App\Interfaces\ControllerInterface;

class EmpresaController extends BaseController implements ControllerInterface
{
    private $empresaService;

    public function __construct(EmpresaService $empresaService)
    {
        $this->empresaService = $empresaService;
    }

    public function getAll(Request $request)
    {
        try {
            
            $data = $this->empresaService->getAll();
            
            if($data) return response()->json(["error"=> false, "msg" =>"", "empresa" => $data], 200);

            return response()->json(["error" => true, "msg" => "Não há registros a serem exibidos.", "empresa" => []], 404);

        } catch (\Throwable $th) {

            return response()->json(["error" => true, "msg" => $th->getMessage()], 500);
        }
    }

    public function store(Request $request)
    {   
        try {
            
            $store = $this->empresaService->store($request->all());
            
            if($store) return response()->json(["error" => false, "msg" => "Empresa Inserida com Sucesso.", "empresa" => $store], 200);
            return false;

        } catch (\Throwable $th) {

            return response()->json(["error" => true, "msg" => $th->getMessage()], 500);
        }
    }

    public function show($id)
    {
        try {
            
            $show = $this->empresaService->show($id);
            
            if($show) return response()->json(["error" => false, "msg" => "", "empresa" => $show], 200);

            return response()->json(["error" => true, "msg" => "Empresa Não Encontrada.", "empresa" => $show], 404);;

        } catch (\Throwable $th) {

            return response()->json(["error" => true, "msg" => $th->getMessage()], 500);
        }
    }

    public function update($id, Request $request)
    {
        try {
            
            $update = $this->empresaService->update($id, $request->all());
            
            if($update) return response()->json(["error" => false, "msg" => "Empresa Atualizado com Sucesso.", "empresa" => $update], 200);

            return response()->json(["error" => true, "msg" => "Não foi Possível Atualizar. Empresa não encontrada."], 404);


        } catch (\Throwable $th) {

            return response()->json(["error" => true, "msg" => $th->getMessage()], 500);
        }
    }

    public function delete($id)
    {
        try {
            
            $delete = $this->empresaService->delete($id, array());
            
            if($delete) return response()->json(["error" => false, "msg" => "Empresa Removida com Sucesso.", "empresa" => $delete['id']], 200);

            return response()->json(["error" => true, "msg" => "Não foi Possível Excluir. Empresa não encontrada."], 404);


        } catch (\Throwable $th) {

            return response()->json(["error" => true, "msg" => $th->getMessage()], 500);
        }
    }
}
