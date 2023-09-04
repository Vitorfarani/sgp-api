<?php

namespace App\Services;

use App\Collections\SetorCollection;
use App\Interfaces\BaseInterface;
use App\Models\SetorModel;
use Exception;

class SetorService extends AbstractService implements BaseInterface
{
    protected $setorModel;

    public function __construct(SetorModel $setorModel)
    {
        $this->setorModel = $setorModel;
    }

    public function getAll($filters)
    {
        $searchColumns = [
            'nome',
            'sigla',
            'telefone',
            'responsavel',
            'subordinacao'
        ];
        $sortableColumns = [
            'nome',
            'sigla',
            'responsavel',
            'subordinacao'
        ];

        $query = $this->setorModel::query();

        $this->filterActives($query, $filters);
        $this->applySearch($query, $filters, $searchColumns);
        $this->applyOrder($query, $filters, $sortableColumns);

        return $query->paginate($filters['perPage']);
    }
    public function store(array $data)
    {
        $setorCollection = new SetorCollection($data);
        $validateResult = $setorCollection->validateData();

        if ($validateResult['error'])
            return $validateResult;

        return $this->setorModel::create($validateResult['valid_data']);
    }

    public function show($id)
    {
        $setor = $this->setorModel::find($id);
        if (!$setor)
            throw new Exception("Setor não encontrado", 404);
        return $setor;
    }

    public function update($id, array $data)
    {
        $setorCollection = new SetorCollection($data);
        $validateResult = $setorCollection->validateData();

        if ($validateResult['error'])
            return $validateResult;

        $setor = $this->setorModel::find($id);
        if ($setor)
            $setor->update($validateResult['valid_data']);

        return $this->show($id);
    }

    public function delete($id)
    {
        return $this->setorModel::find($id)->delete();
    }
}