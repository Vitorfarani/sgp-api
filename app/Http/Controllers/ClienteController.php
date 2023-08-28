<?php

namespace App\Http\Controllers;

use App\Interfaces\Cliente\ClienteInterface;
use App\Services\ClienteService;
use Laravel\Lumen\Routing\Controller;

class ClienteController extends Controller implements ClienteInterface
{
    private $clienteService;

    public function __construct()
    {
        $this->clienteService = new ClienteService();
    }

    public function getAll()
    {
        $data = $this->clienteService->getAll();
        return response()->json(['errors' => false, "cliente" => $data]);
    }

    public function store(array $data)
    {
        
    }

    public function update($id, array $data)
    {
        
    }

    public function show($id)
    {
        
    }

    public function delete($id)
    {
        
    }

}
