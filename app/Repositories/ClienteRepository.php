<?php

namespace App\Repositories;

use App\Interfaces\BaseInterface;
use App\Models\ClienteModel as Cliente;
use Exception;

class ClienteRepository extends AbstractRepository implements BaseInterface
{
    public function getAll($filters)
    {
        $searchColumns = [
            'nome',
            'descricao'
        ];
        $sortableColumns = [
            'nome',
            'descricao'
        ];
        
        $query = Cliente::query();

        $this->filterActives($query, $filters);
        $this->applySearch($query, $filters, $searchColumns);
        $this->applyOrder($query, $filters, $sortableColumns);
     
        return $query->paginate($filters['perPage']);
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
        
        $cliente->update($data);
        return $this->show($id);
    }

    public function delete($id)
    {
        return Cliente::find($id)->delete();
    }
}
