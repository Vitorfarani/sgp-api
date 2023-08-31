<?php 

namespace App\Services;

use App\Collections\ConhecimentoNivelCollection;
use App\Interfaces\BaseInterface;
use App\Repositories\ConhecimentoNivelRepository;

class ConhecimentoNivelService implements BaseInterface
{
    protected $conhecimentoNivelRepository;

    public function __construct(ConhecimentoNivelRepository $conhecimentoNivelRepository)
    {
        $this->conhecimentoNivelRepository = $conhecimentoNivelRepository;
    }

    public function getAll()
    {
        return $this->conhecimentoNivelRepository->getAll();
    }

    public function store($data)
    {
        //$clienteCollection = new ClienteCollection($data);
        return $this->conhecimentoNivelRepository->store($data);
    }

    public function show($id)
    {
        return $this->conhecimentoNivelRepository->show($id);
    }

    public function update($id, array $data)
    {
        return $this->conhecimentoNivelRepository->update($id, $data);
    }

    public function delete($id)
    {
        return $this->conhecimentoNivelRepository->delete($id);
    }
}
