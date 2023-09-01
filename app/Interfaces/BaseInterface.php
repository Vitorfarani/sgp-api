<?php 

namespace App\Interfaces;

interface BaseInterface
{
    public function getAll(array $filters);
    public function store(array $data);
    public function show($id);
    public function update($id, array $data);
    public function delete($id);
}
