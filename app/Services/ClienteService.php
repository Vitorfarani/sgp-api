<?php 

namespace App\Services;

use App\Collections\ClienteCollection;
use App\Interfaces\BaseInterface;
use App\Repositories\ClienteRepository;

class ClienteService implements BaseInterface
{
    protected $clienteRepository;

    public function __construct(ClienteRepository $clienteRepository)
    {
        $this->clienteRepository = $clienteRepository;
    }

    public function getAll($filters)
    {
        return $this->clienteRepository->getAll($filters);
    }

    public function store($data)
    {
        //$clienteCollection = new ClienteCollection($data);
        return $this->clienteRepository->store($data);
    }

    public function show($id)
    {
        return $this->clienteRepository->show($id);
    }

    public function update($id, array $data)
    {
        return $this->clienteRepository->update($id, $data);
    }

    public function delete($id)
    {
        return $this->clienteRepository->delete($id);
    }
}
