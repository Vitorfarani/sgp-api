<?php

namespace App\Services;

use App\Collections\ConhecimentoCollection;
use App\Interfaces\BaseInterface;
use App\Models\ConhecimentoModel;
use Exception;

class ConhecimentoService extends AbstractService implements BaseInterface
{
    protected $conhecimentoModel;

    public function __construct(ConhecimentoModel $conhecimentoModel)
    {
        $this->conhecimentoModel = $conhecimentoModel;
    }

    public function getAllSimple()
    {
        $query = $this->conhecimentoModel::query();

        $this->filterActives($query);

        return $query->get();
    }

    public function getAll($filters)
    {
        $searchColumns = ['nome', 'descricao', 'dificuldade', 'conhecimento_classe_id', 'conhecimento_nivel_id'];
        $sortableColumns = ['nome', 'descricao', 'dificuldade', 'conhecimento_classe_id', 'conhecimento_nivel_id'];

        $query = $this->conhecimentoModel::query()
            ->with('conhecimentoClasse')
            ->with('conhecimentoNivel');

        $this->filterActives($query, $filters);
        $this->applySearch($query, $filters, $searchColumns);
        $this->applyOrder($query, $filters, $sortableColumns);

        return $query->paginate($filters['perPage']);
    }

    public function store(array $data)
    {
        $conhecimentoCollection = new ConhecimentoCollection($data);
        $validateResult = $conhecimentoCollection->validateData();

        if ($validateResult['error']) return $validateResult;

        return $this->conhecimentoModel::create($validateResult['valid_data']);
    }

    public function show($id)
    {
        $conhecimento = $this->conhecimentoModel::find($id);
        if (!$conhecimento) throw new Exception("Classe de Conhecimento não encontrada", 404);
        return $conhecimento;
    }

    public function update($id, array $data)
    {
        $conhecimentoCollection = new ConhecimentoCollection($data);
        $validateResult = $conhecimentoCollection->validateData();

        if ($validateResult['error']) return $validateResult;
        
        $conhecimento = $this->conhecimentoModel::find( (int) $id);
        if($conhecimento) $conhecimento->update($validateResult['valid_data']); 

        return $this->show($id);
    }

    public function delete($id)
    {
        return $this->conhecimentoModel::find($id)->delete();
    }
}
