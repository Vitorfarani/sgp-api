<?php

namespace App\Services;

use App\Collections\ProjetoFaseCollection;
use App\Interfaces\BaseInterface;
use App\Models\ProjetoFaseModel;
use Exception;

class ProjetoFaseService extends AbstractService implements BaseInterface
{
    protected $projetoFase;

    public function __construct(ProjetoFaseModel $projetoFase)
    {
        $this->projetoFase = $projetoFase;
    }

    public function getAll($filters)
    {
        $searchColumns = ['nome'];
        $sortableColumns = ['nome'];

        $query = $this->projetoFase::query();

        $this->filterActives($query, $filters);
        $this->applySearch($query, $filters, $searchColumns);
        $this->applyOrder($query, $filters, $sortableColumns);

        return $query->paginate($filters['perPage']);
    }

    public function store(array $data)
    {
        $projetoFaseCollection = new ProjetoFaseCollection($data);
        $validateResult = $projetoFaseCollection->validateData();

        if ($validateResult['error']) return $validateResult;

        return $this->projetoFase::create($validateResult['valid_data']);
    }

    public function show($id)
    {
        $projetoFase = $this->projetoFase::find($id);
        if (!$projetoFase) throw new Exception("Não encontrado", 404);
        
        return $projetoFase;
    }

    public function update($id, array $data)
    {
        $projetoFaseCollection = new ProjetoFaseCollection($data);
        $validateResult = $projetoFaseCollection->validateData();

        if ($validateResult['error']) return $validateResult;
        
        $projetoFase = $this->projetoFase::find($id);
        if($projetoFase) $projetoFase->update($validateResult['valid_data']); 

        return $this->show($id);
    }

    public function delete($id)
    {
        return $this->projetoFase::find($id)->delete();
    }
}
