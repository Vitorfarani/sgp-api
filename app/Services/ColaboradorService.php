<?php

namespace App\Services;

use App\Collections\ColaboradorCollection;
use App\Interfaces\BaseInterface;
use App\Models\ColaboradorModel;
use Exception;

class ColaboradorService extends AbstractService implements BaseInterface
{
    protected $colaboradorModel;

    public function __construct(ColaboradorModel $colaboradorModel)
    {
        $this->colaboradorModel = $colaboradorModel;
    }


    public function getAllSimple()
    {
        $query = $this->colaboradorModel::query();

        $this->filterActives($query);

        return $query->get();
    }
    
    public function getAll($filters)
    {
        $searchColumns = [
            'nome',
            'email',
            'cpf',
            'pr',
            'nascimento',
            'setor_id'
        ];
        $sortableColumns = [
            'nome',
            'email',
            'pr',
            'nascimento',
            'setor_id'
        ];

        $query = $this->colaboradorModel::query();

        $this->filterActives($query, $filters);
        $this->applySearch($query, $filters, $searchColumns);
        $this->applyOrder($query, $filters, $sortableColumns);

        return $query->paginate($filters['perPage']);
    }
    public function store(array $data)
    {
        $colaboradorCollection = new ColaboradorCollection($data);
        $validateResult = $colaboradorCollection->validateData();

        if ($validateResult['error'])
            return $validateResult;

        return $this->colaboradorModel::create($validateResult['valid_data']);
    }

    public function show($id)
    {
        $colaborador = $this->colaboradorModel::find($id);
        if (!$colaborador)
            throw new Exception("Colaborador não encontrado", 404);
        return $colaborador;
    }

    public function update($id, array $data)
    {
        $data['id'] = $id;
        $colaboradorCollection = new ColaboradorCollection($data);
        $validateResult = $colaboradorCollection->validateData(true);

        if ($validateResult['error'])
            return $validateResult;

        $colaborador = $this->colaboradorModel::find($id);
        if ($colaborador)
            $colaborador->update($validateResult['valid_data']);

        return $this->show($id);
    }

    public function delete($id)
    {
        return $this->colaboradorModel::find($id)->delete();
    }
}