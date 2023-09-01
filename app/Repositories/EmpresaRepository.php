<?php

namespace App\Repositories;

use App\Interfaces\BaseInterface;
use App\Models\EmpresaModel as Empresa;

class EmpresaRepository implements BaseInterface
{
    public function getAll()
    {
        return Empresa::getAll();
    }

    public function store(array $data)
    {
        return Empresa::store($data);
    }

    public function show($id)
    {
        return Empresa::show($id);
    }

    public function update($id, array $data)
    {
        $empresa = Empresa::find($id);
        if ($empresa) {
            $empresa->updateData($id, $data);
            return $empresa['id'];
        }
        return null;
    }

    public function delete($id)
    {
        $empresa = Empresa::find($id);

        $logicDelete = ["id"=>$id, "active" => 0, "deleted_at"=> 1];
        if ($empresa) {
            $empresa->update($logicDelete);
            return $empresa;
        }
        return null;
    }
}
