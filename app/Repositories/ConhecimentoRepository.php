<?php

namespace App\Repositories;

use App\Interfaces\BaseInterface;
use App\Models\ConhecimentoClasseModel;
use App\Models\ConhecimentoModel as Conhecimento;
use Illuminate\Database\Eloquent\Builder;

class ConhecimentoRepository extends AbstractRepository implements BaseInterface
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
        
        $query = Conhecimento::query()
            ->with('conhecimentoClasse')
            ->with('conhecimentoNivel');

        $this->filterActives($query, $filters);
        $this->applySearch($query, $filters, $searchColumns);
        $this->applyOrder($query, $filters, $sortableColumns);
     
        return $query->paginate($filters['perPage']);
    }

    public function store(array $data)
    {
        $created = Conhecimento::create($data);
        return $this->show($created->id);
    }

    public function show($id)
    {
        return Conhecimento::with('conhecimentoClasse')->with('conhecimentoNivel')->find($id);
    }

    public function update($id, array $data)
    {
        $conhecimento = Conhecimento::find($id);
        if ($conhecimento) {
            $conhecimento->update($id, $data);
            return $conhecimento;
        }
        return null;
    }

    public function delete($id)
    {
        return Conhecimento::find($id)->delete();
    }
}
