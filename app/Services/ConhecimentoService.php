<?php 

namespace App\Services;

use App\Collections\ConhecimentoCollection;
use App\Interfaces\BaseInterface;
use App\Repositories\ConhecimentoRepository;

class ConhecimentoService implements BaseInterface
{
    protected $conhecimentoRepository;

    public function __construct(ConhecimentoRepository $conhecimentoRepository)
    {
        $this->conhecimentoRepository = $conhecimentoRepository;
    }

    public function getAll($filters)
    {
        return $this->conhecimentoRepository->getAll($filters);
    }

    public function store($data)
    {
        //$clienteCollection = new ClienteCollection($data);
        return $this->conhecimentoRepository->store($data);
    }

    public function show($id)
    {
        return $this->conhecimentoRepository->show($id);
    }

    public function update($id, array $data)
    {
        return $this->conhecimentoRepository->update($id, $data);
    }

    public function delete($id)
    {
        return $this->conhecimentoRepository->delete($id);
    }
}
