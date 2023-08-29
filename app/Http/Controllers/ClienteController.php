<?php

namespace App\Http\Controllers;

use App\Services\ClienteService;
use Laravel\Lumen\Routing\Controller;
use Illuminate\Http\Client\Request;
use Illuminate\Http\Client\Response;
use App\Interfaces\ControllerInterface;

class ClienteController extends Controller implements ControllerInterface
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

    public function store(Request $request, Response $response)
    {
        // Usar $this->clienteService->store($request->all());
    }

    public function show(Request $request, Response $response)
    {
        // Usar $this->clienteService->show($id);
    }

    public function update(Request $request, Response $response)
    {
        // Usar $this->clienteService->updateData($id, $request->all());
    }

    public function delete(Request $request, Response $response)
    {
        // Usar $this->clienteService->deleteData($id);
    }
}
