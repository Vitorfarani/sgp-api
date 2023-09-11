<?php

namespace App\Services;

use App\Collections\ClienteCollection;
use App\Interfaces\BaseInterface;
use App\Models\ClienteModel;
use Exception;

class ClienteService extends AbstractService implements BaseInterface
{
    protected $clienteModel;

    public function __construct(ClienteModel $clienteModel)
    {
        $this->clienteModel = $clienteModel;
    }

    public function getAll($filters)
    {
        $searchColumns = [
            'nome',
            'email',
            'telefone',
            'responsavel'
        ];
        $sortableColumns = [
            'nome',
            'email',
            'responsavel'
        ];

        $query = $this->clienteModel::query();

        $this->filterActives($query, $filters);
        $this->applySearch($query, $filters, $searchColumns);
        $this->applyOrder($query, $filters, $sortableColumns);

        return $query->paginate($filters['perPage']);
    }

    public function store(array $data)
    {
        $clienteCollection = new ClienteCollection($data);
        $validateResult = $clienteCollection->validateData();

        if ($validateResult['error']) return $validateResult;

        return $this->clienteModel::create($validateResult['valid_data']);
    }

    public function show($id)
    {
        $cliente = $this->clienteModel::find($id);
        if (!$cliente) throw new Exception("Cliente não encontrado", 404);
        return $cliente;
    }

    public function update($id, array $data)
    {
        $clienteCollection = new ClienteCollection($data);
        $validateResult = $clienteCollection->validateData();

        if ($validateResult['error']) return $validateResult;
        
        $cliente = $this->clienteModel::find($id);
        if($cliente) $cliente->update($validateResult['valid_data']); 

        return $this->show($id);
    }

    public function delete($id)
    {
        return $this->clienteModel::find($id)->delete();
    }
}
