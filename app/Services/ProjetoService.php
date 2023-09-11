<?php

namespace App\Services;

use App\Collections\ProjetoCollection;
use App\Interfaces\BaseInterface;
use App\Models\ProjetoModel;

use Exception;

class ProjetoService extends AbstractService implements BaseInterface
{
    protected $projetoModel;

    public function __construct(ProjetoModel $projetoModel)
    {
        $this->projetoModel = $projetoModel;
    }

    public function getAll($filters)
    {
        $searchColumns = ['nome', 'descricao', 'dificuldade', 'conhecimento_classe_id', 'conhecimento_nivel_id'];
        $sortableColumns = ['nome', 'descricao', 'dificuldade', 'conhecimento_classe_id', 'conhecimento_nivel_id'];

        $query = $this->projetoModel::query()
            ->with('cliente')
            ->with('projetoFase')
            ->with('projetoStatus')
            ->with('projetoSetor')
            ->with('projetoResponsavel')
            ->with('projetoConhecimento');

        $this->filterActives($query, $filters);
        $this->applySearch($query, $filters, $searchColumns);
        $this->applyOrder($query, $filters, $sortableColumns);

        return $query->paginate($filters['perPage']);
    }

    public function store(array $data)
    {
        $projetoCollection = new ProjetoCollection($data);
        $validateResult = $projetoCollection->validateData();

        if ($validateResult['error']) return $validateResult;

        return $this->projetoModel::create($validateResult['valid_data']);
    }

    public function show($id)
    {
        $projeto = $this->projetoModel::find($id);
        $projeto->load([
            'cliente',
            'projetoFase',
            'projetoStatus',
            'projetoSetor',
            'projetoResponsavel',
            'projetoConhecimento'
        ]);
        if (!$projeto) throw new Exception("Não encontrado", 404);
        
        return $projeto;
    }

    public function update($id, array $data)
    {
        $projetoCollection = new ProjetoCollection($data);
        $validateResult = $projetoCollection->validateData();

        if ($validateResult['error']) return $validateResult;
        
        $projeto = $this->projetoModel::find( (int) $id);
        
        if($projeto) $projeto->update($validateResult['valid_data']); 

        return $this->show($id);
    }

    public function delete($id)
    {
        return $this->projetoModel::find($id)->delete();
    }
}
