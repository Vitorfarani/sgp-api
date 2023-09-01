<?php

namespace App\Repositories;

use App\Interfaces\BaseInterface;
use App\Models\SetorModel as Setor;

class SetorRepository implements BaseInterface
{
    public function getAll()
    {
        return Setor::getAll();
    }

    public function store(array $data)
    {
        return Setor::store($data);
    }

    public function show($id)
    {
        return Setor::show($id);
    }

    public function update($id, array $data)
    {
        $setor = Setor::find($id);
        if ($setor) {
            $setor->updateData($id, $data);
            return $setor['id'];
        }
        return null;
    }

    public function delete($id)
    {
        $setor = Setor::find($id);

        $logicDelete = ["id"=>$id, "active" => 0, "deleted_at"=> 1];
        if ($setor) {
            $setor->update($logicDelete);
            return $setor;
        }
        return null;
    }
}
