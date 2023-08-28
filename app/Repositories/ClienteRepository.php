<?php

namespace App\Repositories;

use App\Interfaces\Cliente\ClienteInterface;
use App\Models\ClienteModel as Cliente;

class ClienteRepository implements ClienteInterface
{
    public function getAll()
    {
        return Cliente::all();
    }

    public function store(array $data)
    {
        return Cliente::store($data);
    }

    public function show($id)
    {
        return Cliente::find($id);
    }

    public function update($id, array $data)
    {
        $cliente = Cliente::find($id);
        if ($cliente) {
            $cliente->update($data);
            return $cliente;
        }
        return null;
    }

    public function delete($id)
    {
        $cliente = Cliente::find($id);
        if ($cliente) {
            $cliente->delete();
            return true;
        }
        return false;
    }
}
