<?php 

namespace App\Services;

use App\Collections\SetorCollection;
use App\Interfaces\BaseInterface;
use App\Repositories\SetorRepository;

class SetorService implements BaseInterface
{
    protected $setorRepository;

    public function __construct(SetorRepository $setorRepository)
    {
        $this->setorRepository = $setorRepository;
    }

    public function getAll()
    {
        return $this->setorRepository->getAll();
    }

    public function store($data)
    {
        return $this->setorRepository->store($data);
    }

    public function show($id)
    {
        return $this->setorRepository->show($id);
    }

    public function update($id, $data)
    {
        return $this->setorRepository->update($id, $data);
    }

    public function delete($id)
    {
        return $this->setorRepository->delete($id);
    }
}
