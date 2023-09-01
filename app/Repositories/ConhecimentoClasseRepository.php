<?php

namespace App\Repositories;

use App\Interfaces\BaseInterface;
use App\Models\ConhecimentoClasseModel as ConhecimentoClasse;

class ConhecimentoClasseRepository implements BaseInterface
{
    public function getAll()
    {
        return ConhecimentoClasse::getAll();
    }

    public function store(array $data)
    {
        return ConhecimentoClasse::store($data);
    }

    public function show($id)
    {
        return ConhecimentoClasse::show($id);
    }

    public function update($id, array $data)
    {
        $conhecimentoClasse = ConhecimentoClasse::find($id);
        if ($conhecimentoClasse) {
            $conhecimentoClasse->updateData($id, $data);
            return $conhecimentoClasse['id'];
        }
        return null;
    }

    public function delete($id)
    {
        $conhecimentoClasse = ConhecimentoClasse::find($id);

        $logicDelete = ["id"=>$id, "active" => 0, "deleted_at"=> 1];
        if ($conhecimentoClasse) {
            $conhecimentoClasse->update($logicDelete);
            return $conhecimentoClasse;
        }
        return null;
    }
}
