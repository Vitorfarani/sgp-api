<?php

namespace App\Services;

use App\Collections\ProjetoStatusCollection;
use App\Interfaces\BaseInterface;
use App\Models\ProjetoStatusModel;
use Exception;

class ProjetoStatusService extends AbstractService implements BaseInterface
{
    protected $projetoStatus;

    public function __construct(ProjetoStatusModel $projetoStatus)
    {
        $this->projetoStatus = $projetoStatus;
    }

    public function getAll($filters)
    {
        $searchColumns = ['nome'];
        $sortableColumns = ['nome'];

        $query = $this->projetoStatus::query();

        $this->filterActives($query, $filters);
        $this->applySearch($query, $filters, $searchColumns);
        $this->applyOrder($query, $filters, $sortableColumns);

        return $query->paginate($filters['perPage']);
    }

    public function store(array $data)
    {
        $projetoStatusCollection = new ProjetoStatusCollection($data);
        $validateResult = $projetoStatusCollection->validateData();

        if ($validateResult['error']) return $validateResult;

        return $this->projetoStatus::create($validateResult['valid_data']);
    }

    public function show($id)
    {
        $projetoStatus = $this->projetoStatus::find($id);
        if (!$projetoStatus) throw new Exception("Não encontrado", 404);
        
        return $projetoStatus;
    }

    public function update($id, array $data)
    {
        $projetoStatusCollection = new ProjetoStatusCollection($data);
        $validateResult = $projetoStatusCollection->validateData();

        if ($validateResult['error']) return $validateResult;
        
        $projetoStatus = $this->projetoStatus::find($id);
        if($projetoStatus) $projetoStatus->update($validateResult['valid_data']); 

        return $this->show($id);
    }

    public function delete($id)
    {
        return $this->projetoStatus::find($id)->delete();
    }
}
