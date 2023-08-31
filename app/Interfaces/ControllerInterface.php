<?php 

namespace App\Interfaces;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

interface ControllerInterface
{
    public function getAll();
    public function store(Request $request);
    public function show($id);
    public function update($id, Request $request);
    public function delete($id);
}

