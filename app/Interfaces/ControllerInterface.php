<?php 

namespace App\Interfaces;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

interface ControllerInterface
{
    public function getAll(Request $request, Response $response);
    public function store(Request $request, Response $response);
    public function show(Request $request, Response $response);
    public function update(Request $request, Response $response);
    public function delete(Request $request, Response $response);
}
