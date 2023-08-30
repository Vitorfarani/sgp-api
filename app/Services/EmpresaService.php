<?php 

namespace App\Services;

use App\Collections\EmpresaCollection;
use App\Interfaces\BaseInterface;
use App\Repositories\EmpresaRepository;

class EmpresaService implements BaseInterface
{
    protected $empresaRepository;

    public function __construct(EmpresaRepository $empresaRepository)
    {
        $this->empresaRepository = $empresaRepository;
    }

    public function getAll()
    {
        return $this->empresaRepository->getAll();
    }

    public function store($data)
    {
        return $this->empresaRepository->store($data);
    }

    public function show($id)
    {
        return $this->empresaRepository->show($id);
    }

    public function update($id, $data)
    {
        return $this->empresaRepository->update($id, $data);
    }

    public function delete($id)
    {
        return $this->empresaRepository->delete($id);
    }
}
