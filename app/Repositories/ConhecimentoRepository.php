<?php

namespace App\Repositories;

use App\Interfaces\BaseInterface;
use App\Models\ConhecimentoModel as Conhecimento;

class ConhecimentoRepository implements BaseInterface
{
    public function getAll()
    {
        return Conhecimento::getAll();
    }

    public function store(array $data)
    {
        return Conhecimento::store($data);
    }

    public function show($id)
    {
        return Conhecimento::show($id);
    }

    public function update($id, array $data)
    {
        $conhecimento = Conhecimento::find($id);
        if ($conhecimento) {
            $conhecimento->updateData($id, $data);
            return $conhecimento;
        }
        return null;
    }

    public function delete($id)
    {
        $conhecimento = Conhecimento::find($id);

        $logicDelete = ["id"=>$id, "active" => 0, "deleted"=> 1];
        if ($conhecimento) {
            $conhecimento->update($logicDelete);
            return $conhecimento;
        }
        return null;
    }
}
