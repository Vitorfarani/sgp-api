<?php

namespace App\Repositories;

use App\Interfaces\BaseInterface;
use App\Models\ClienteModel as Cliente;

class ClienteRepository implements BaseInterface
{
    public function getAll()
    {
        return Cliente::getAll();
    }

    public function store(array $data)
    {
        return Cliente::store($data);
    }

    public function show($id)
    {
        return Cliente::show($id);
    }

    public function update($id, array $data)
    {
        $cliente = Cliente::find($id);
        if ($cliente) {
            $cliente->updateData($id, $data);
            return $cliente;
        }
        return null;
    }

    public function delete($id)
    {
        $cliente = Cliente::find($id);

        $logicDelete = ["id"=>$id, "active" => 0, "deleted"=> 1];
        if ($cliente) {
            $cliente->update($logicDelete);
            return $cliente;
        }
        return null;
    }
}
