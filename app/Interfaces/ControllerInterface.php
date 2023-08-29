<?php 

namespace App\Interfaces;
use Illuminate\Http\Client\Request;
use Illuminate\Http\Client\Response;

interface ControllerInterface
{
    public function getAll();
    public function store(Request $request, Response $response);
    public function show(Request $request, Response $response);
    public function update(Request $request, Response $response);
    public function delete(Request $request, Response $response);
}
