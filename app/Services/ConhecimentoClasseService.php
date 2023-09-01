<?php 

namespace App\Services;

use App\Collections\ConhecimentoClasseCollection;
use App\Interfaces\BaseInterface;
use App\Repositories\ConhecimentoClasseRepository;

class ConhecimentoClasseService implements BaseInterface
{
    protected $conhecimentoClasseService;

    public function __construct(ConhecimentoClasseRepository $conhecimentoClasseService)
    {
        $this->conhecimentoClasseService = $conhecimentoClasseService;
    }

    public function getAll($filters)
    {
        return $this->conhecimentoClasseService->getAll($filters);
    }

    public function store($data)
    {
        return $this->conhecimentoClasseService->store($data);
    }

    public function show($id)
    {
        return $this->conhecimentoClasseService->show($id);
    }

    public function update($id, $data)
    {
        return $this->conhecimentoClasseService->update($id, $data);
    }

    public function delete($id)
    {
        return $this->conhecimentoClasseService->delete($id);
    }
}
