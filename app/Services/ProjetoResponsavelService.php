<?php

namespace App\Services;

use App\Collections\ProjetoResponsavelCollection;
use App\Interfaces\BaseInterface;
use App\Models\ProjetoResponsavelModel;

use Exception;

class ProjetoResponsavelService extends AbstractService implements BaseInterface
{
    protected $projetoResponsavelModel;

    public function __construct(ProjetoResponsavelModel $projetoResponsavelModel)
    {
        $this->projetoResponsavelModel = $projetoResponsavelModel;
    }

    public function getAll($filters)
    {
        $searchColumns = ['projeto_id', 'setor_id', 'inicio', 'fim'];
        $sortableColumns = ['projeto_id', 'setor_id', 'inicio', 'fim'];

        $query = $this->projetoResponsavelModel::query();
            // ->with('projeto')
            // ->with('setor');

        $this->filterActives($query, $filters);
        $this->applySearch($query, $filters, $searchColumns);
        $this->applyOrder($query, $filters, $sortableColumns);

        return $query->paginate($filters['perPage']);
    }

    public function store(array $data)
    {
        $projetoResponsavelCollection = new ProjetoResponsavelCollection($data);
        $validateResult = $projetoResponsavelCollection->validateData();

        if ($validateResult['error']) return $validateResult;

        return $this->projetoResponsavelModel::create($validateResult['valid_data']);
    }

    public function show($id)
    {
        $projetoResponsavel = $this->projetoResponsavelModel::find($id);
        if (!$projetoResponsavel) throw new Exception("Não encontrado", 404);
        return $projetoResponsavel;
    }

    public function update($id, array $data)
    {
        $projetoResponsavelCollection = new ProjetoResponsavelCollection($data);
        $validateResult = $projetoResponsavelCollection->validateData();

        if ($validateResult['error']) return $validateResult;
        
        $projetoResponsavel = $this->projetoResponsavelModel::find( (int) $id);
        if($projetoResponsavel) $projetoResponsavel->update($validateResult['valid_data']); 

        return $this->show($id);
    }

    public function delete($id)
    {
        return $this->projetoResponsavelModel::find($id)->delete();
    }
}
