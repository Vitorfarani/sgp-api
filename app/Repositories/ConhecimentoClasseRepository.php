<?php

namespace App\Repositories;

use App\Interfaces\BaseInterface;
use App\Models\ConhecimentoClasseModel as ConhecimentoClasse;
use Exception;

class ConhecimentoClasseRepository extends AbstractRepository implements BaseInterface
{
    public function getAll($filters)
    {
        $searchColumns = [
            'nome',
            'descricao'
        ];
        $sortableColumns = [
            'nome',
            'descricao'
        ];
        
        $query = ConhecimentoClasse::query();

        $this->filterActives($query, $filters);
        $this->applySearch($query, $filters, $searchColumns);
        $this->applyOrder($query, $filters, $sortableColumns);
     
        return $query->paginate($filters['perPage']);
    }

    public function store(array $data)
    {
        $created = ConhecimentoClasse::create($data);
        return $this->show($created->id);
    }

    public function show($id)
    {
        return ConhecimentoClasse::find($id);
    }

    public function update($id, $data )
    {
        $conhecimento = ConhecimentoClasse::find($id);
        
        if ($conhecimento) {
            $conhecimento->update($data);
            return $conhecimento;
        }
        return null;
    }

    public function delete($id)
    {
        return ConhecimentoClasse::find($id)->delete();
    }
}
