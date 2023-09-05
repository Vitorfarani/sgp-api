<?php

namespace App\Services;

use App\Collections\EmpresaCollection;
use App\Interfaces\BaseInterface;
use App\Models\EmpresaModel;
use Exception;

class EmpresaService extends AbstractService implements BaseInterface
{
    protected $empresa;

    public function __construct(EmpresaModel $empresa)
    {
        $this->empresa = $empresa;
    }

    public function getAllSimple()
    {
        $query = $this->empresa::query();

        $this->filterActives($query);

        return $query->get();
    }

    public function getAll($filters)
    {
        $searchColumns = ['nome','endereco'];
        $sortableColumns = ['nome','endereco'];

        $query = $this->empresa::query();

        $this->filterActives($query, $filters);
        $this->applySearch($query, $filters, $searchColumns);
        $this->applyOrder($query, $filters, $sortableColumns);

        return $query->paginate($filters['perPage']);
    }

    public function store(array $data)
    {
        $empresaCollection = new EmpresaCollection($data);
        $validateResult = $empresaCollection->validateData();

        if ($validateResult['error']) return $validateResult;

        return $this->empresa::create($validateResult['valid_data']);
    }

    public function show($id)
    {
        $cliente = $this->empresa::find($id);
        if (!$cliente) throw new Exception("Cliente não encontrado", 404);
        return $cliente;
    }

    public function update($id, array $data)
    {
        $empresaCollection = new EmpresaCollection($data);
        $validateResult = $empresaCollection->validateData();

        if ($validateResult['error']) return $validateResult;
        
        $cliente = $this->empresa::find($id);
        if($cliente) $cliente->update($validateResult['valid_data']); 

        return $this->show($id);
    }

    public function delete($id)
    {
        return $this->empresa::find($id)->delete();
    }
}
