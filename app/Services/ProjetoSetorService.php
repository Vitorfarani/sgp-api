<?php

namespace App\Services;

use App\Collections\ProjetoSetorCollection;
use App\Interfaces\BaseInterface;
use App\Models\ProjetoSetorModel;

use Exception;

class ProjetoSetorService extends AbstractService implements BaseInterface
{
    protected $projetoSetorModel;

    public function __construct(ProjetoSetorModel $projetoModel)
    {
        $this->projetoSetorModel = $projetoModel;
    }

    public function getAll($filters)
    {
        $searchColumns = ['projeto_id', 'setor_id', 'inicio', 'fim'];
        $sortableColumns = ['projeto_id', 'setor_id', 'inicio', 'fim'];

        $query = $this->projetoSetorModel::query();
            // ->with('projeto')
            // ->with('setor');

        $this->filterActives($query, $filters);
        $this->applySearch($query, $filters, $searchColumns);
        $this->applyOrder($query, $filters, $sortableColumns);

        return $query->paginate($filters['perPage']);
    }

    public function store(array $data)
    {
        $projetoSetorCollection = new ProjetoSetorCollection($data);
        $validateResult = $projetoSetorCollection->validateData();

        if ($validateResult['error']) return $validateResult;

        return $this->projetoSetorModel::create($validateResult['valid_data']);
    }

    public function show($id)
    {
        $projetoSetor = $this->projetoSetorModel::find($id);
        if (!$projetoSetor) throw new Exception("Não encontrado", 404);
        return $projetoSetor;
    }

    public function update($id, array $data)
    {
        $projetoSetorCollection = new ProjetoSetorCollection($data);
        $validateResult = $projetoSetorCollection->validateData();

        if ($validateResult['error']) return $validateResult;
        
        $projetoSetor = $this->projetoSetorModel::find( (int) $id);
        if($projetoSetor) $projetoSetor->update($validateResult['valid_data']); 

        return $this->show($id);
    }

    public function delete($id)
    {
        return $this->projetoSetorModel::find($id)->delete();
    }
}
