<?php 

namespace App\Services;

use App\Interfaces\Cliente\ClienteInterface;
use App\Repositories\ClienteRepository;

class ClienteService implements ClienteInterface
{
    protected $clienteRepository;

    public function __construct()
    {
        $this->clienteRepository = new ClienteRepository();
    }

    public function getAll()
    {
        return $this->clienteRepository->getAll();
    }

    public function store(array $data)
    {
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
