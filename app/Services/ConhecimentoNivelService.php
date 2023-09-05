<?php

namespace App\Services;

use App\Collections\ConhecimentoNivelCollection;
use App\Interfaces\BaseInterface;
use App\Models\ConhecimentoNivelModel;
use Exception;

class ConhecimentoNivelService extends AbstractService implements BaseInterface
{
    protected $conhecimentoNivelModel;

    public function __construct(ConhecimentoNivelModel $conhecimentoNivelModel)
    {
        $this->conhecimentoNivelModel = $conhecimentoNivelModel;
    }
    public function getAllSimple()
    {
        $query = $this->conhecimentoNivelModel::query();

        $this->filterActives($query);

        return $query->get();
    }

    public function getAll($filters)
    {
        $searchColumns = ['nome'];
        $sortableColumns = ['nome'];

        $query = $this->conhecimentoNivelModel::query();

        $this->filterActives($query, $filters);
        $this->applySearch($query, $filters, $searchColumns);
        $this->applyOrder($query, $filters, $sortableColumns);

        return $query->paginate($filters['perPage']);
    }

    public function store(array $data)
    {
        $conhecimentoNivelCollection = new ConhecimentoNivelCollection($data);
        $validateResult = $conhecimentoNivelCollection->validateData();

        if ($validateResult['error']) return $validateResult;

        return $this->conhecimentoNivelModel::create($validateResult['valid_data']);
    }

    public function show($id)
    {
        $conhecimentoClasse = $this->conhecimentoNivelModel::find($id);
        if (!$conhecimentoClasse) throw new Exception("Classe de Conhecimento não encontrada", 404);
        return $conhecimentoClasse;
    }

    public function update($id, array $data)
    {
        $conhecimentoNivelCollection = new ConhecimentoNivelCollection($data);
        $validateResult = $conhecimentoNivelCollection->validateData();

        if ($validateResult['error']) return $validateResult;
        
        $conhecimentoClasse = $this->conhecimentoNivelModel::find( (int) $id);
        if($conhecimentoClasse) $conhecimentoClasse->update($validateResult['valid_data']); 

        return $this->show($id);
    }

    public function delete($id)
    {
        return $this->conhecimentoNivelModel::find($id)->delete();
    }
}
