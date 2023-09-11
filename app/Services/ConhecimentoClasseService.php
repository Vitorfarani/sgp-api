<?php

namespace App\Services;

use App\Collections\ConhecimentoClasseCollection;
use App\Interfaces\BaseInterface;
use App\Models\ConhecimentoClasseModel;
use Exception;

class ConhecimentoClasseService extends AbstractService implements BaseInterface
{
    protected $conhecimentoClasseModel;

    public function __construct(ConhecimentoClasseModel $conhecimentoClasseModel)
    {
        $this->conhecimentoClasseModel = $conhecimentoClasseModel;
    }
    
    public function getAllSimple()
    {
        $query = $this->conhecimentoClasseModel::query();

        $this->filterActives($query);

        return $query->get();
    }

    public function getAll($filters)
    {
        $searchColumns = ['nome'];
        $sortableColumns = ['nome'];

        $query = $this->conhecimentoClasseModel::query();

        $this->filterActives($query, $filters);
        $this->applySearch($query, $filters, $searchColumns);
        $this->applyOrder($query, $filters, $sortableColumns);

        return $query->paginate($filters['perPage']);
    }

    public function store(array $data)
    {
        $conhecimentoClasseCollection = new ConhecimentoClasseCollection($data);
        $validateResult = $conhecimentoClasseCollection->validateData();

        if ($validateResult['error']) return $validateResult;

        return $this->conhecimentoClasseModel::create($validateResult['valid_data']);
    }

    public function show($id)
    {
        $conhecimentoClasse = $this->conhecimentoClasseModel::find($id);
        if (!$conhecimentoClasse) throw new Exception("Classe de Conhecimento não encontrada", 404);
        return $conhecimentoClasse;
    }

    public function update($id, array $data)
    {
        $conhecimentoClasseCollection = new ConhecimentoClasseCollection($data);
        $validateResult = $conhecimentoClasseCollection->validateData();

        if ($validateResult['error']) return $validateResult;
        
        $conhecimentoClasse = $this->conhecimentoClasseModel::find( (int) $id);
        if($conhecimentoClasse) $conhecimentoClasse->update($validateResult['valid_data']); 

        return $this->show($id);
    }

    public function delete($id)
    {
        return $this->conhecimentoClasseModel::find($id)->delete();
    }
}
