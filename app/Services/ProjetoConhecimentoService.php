<?php

namespace App\Services;

use App\Collections\ProjetoConhecimentoCollection;
use App\Interfaces\BaseInterface;
use App\Models\ProjetoConhecimentoModel;

use Exception;

class ProjetoConhecimentoService extends AbstractService implements BaseInterface
{
    protected $projetoConhecimento;

    public function __construct(ProjetoConhecimentoModel $projetoConhecimento)
    {
        $this->projetoConhecimento = $projetoConhecimento;
    }

    public function getAll($filters)
    {
        $searchColumns = ['projeto_id', 'conhecimento_id'];
        $sortableColumns = ['projeto_id', 'conhecimento_id'];

        $query = $this->projetoConhecimento::query()
            ->with('projeto')
            ->with('conhecimento');

        $this->filterActives($query, $filters);
        $this->applySearch($query, $filters, $searchColumns);
        $this->applyOrder($query, $filters, $sortableColumns);

        return $query->paginate($filters['perPage']);
    }

    public function store(array $data)
    {
        $projetoConhecimentoCollection = new ProjetoConhecimentoCollection($data);
        $validateResult = $projetoConhecimentoCollection->validateData();

        if ($validateResult['error']) return $validateResult;

        return $this->projetoConhecimento::create($validateResult['valid_data']);
    }

    public function show($id)
    {
        $projetoConhecimento = $this->projetoConhecimento::find($id);
        if (!$projetoConhecimento) throw new Exception("Classe de Conhecimento não encontrada", 404);
        return $projetoConhecimento;
    }

    public function update($id, array $data)
    {
        $projetoConhecimentoCollection = new ProjetoConhecimentoCollection($data);
        $validateResult = $projetoConhecimentoCollection->validateData();

        if ($validateResult['error']) return $validateResult;
        
        $projetoConhecimento = $this->projetoConhecimento::find( (int) $id);
        if($projetoConhecimento) $projetoConhecimento->update($validateResult['valid_data']);

        return $this->show($id);
    }

    public function delete($id)
    {
        return $this->projetoConhecimento::find($id)->delete();
    }
}
