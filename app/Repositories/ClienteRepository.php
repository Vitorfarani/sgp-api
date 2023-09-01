<?php

namespace App\Repositories;

use App\Interfaces\BaseInterface;
use App\Models\ClienteModel as Cliente;
use Exception;

class ClienteRepository implements BaseInterface
{
    public function getAll()
    {
        return Cliente::where('active', 1)->get();
    }

    public function store(array $data)
    {
        return Cliente::create($data);
    }

    public function show($id)
    {
        $cliente = Cliente::find($id);
        if(!$cliente) throw new Exception("Cliente não encontrado", 404);
        return $cliente;
    }

    public function update($id, array $data)
    {
        $cliente = Cliente::find($id);
        if(!$cliente) throw new Exception("Cliente não encontrado", 404);

        return $cliente->update($id, $data);
    }

    public function delete($id)
    {
        $cliente = Cliente::find($id);
        if(!$cliente) throw new Exception("Cliente não encontrado", 404);
        $cliente->softDeleted();
        return $cliente; 
    }
}
