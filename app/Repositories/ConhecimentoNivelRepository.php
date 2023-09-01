<?php

namespace App\Repositories;

use App\Interfaces\BaseInterface;
use App\Models\ConhecimentoNivelModel as ConhecimentoNivel;

class ConhecimentoNivelRepository implements BaseInterface
{
    public function getAll()
    {
        return ConhecimentoNivel::getAll();
    }

    public function store(array $data)
    {
        return ConhecimentoNivel::store($data);
    }

    public function show($id)
    {
        return ConhecimentoNivel::show($id);
    }

    public function update($id, array $data)
    {
        $conhecimentoNivel = ConhecimentoNivel::find($id);
        if ($conhecimentoNivel) {
            $conhecimentoNivel->updateData($id, $data);
            return $conhecimentoNivel;
        }
        return null;
    }

    public function delete($id)
    {
        $conhecimentoNivel = ConhecimentoNivel::find($id);

        $logicDelete = ["id"=>$id, "active" => 0, "deleted_at"=> 1];
        if ($conhecimentoNivel) {
            $conhecimentoNivel->update($logicDelete);
            return $conhecimentoNivel;
        }
        return null;
    }
}
