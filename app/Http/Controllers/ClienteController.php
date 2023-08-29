<?php

namespace App\Http\Controllers;

use App\Interfaces\BaseInterface;
use App\Services\ClienteService;
use Laravel\Lumen\Routing\Controller;

class ClienteController extends Controller implements BaseInterface
{
    private $clienteService;

    public function __construct( ClienteService $clienteService)
    {
        $this->clienteService = $clienteService;
    }

    public function getAll()
    {
        $data = $this->clienteService->getAll();
        return response()->json(['errors' => false, "cliente" => $data]);
    }

    public function store(array $data)
    {
        // Implementação do método store
    }

    public function update($id, array $data)
    {
        // Implementação do método update
    }

    public function show($id)
    {
        // Implementação do método show
    }

    public function delete($id)
    {
        // Implementação do método delete
    }
}
