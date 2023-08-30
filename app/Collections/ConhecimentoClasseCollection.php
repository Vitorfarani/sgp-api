<?php

namespace App\Collections;

use Illuminate\Support\Collection;

class EmpresaCollection extends Collection
{
    public function __construct($items = [])
    {
        parent::__construct($items);
    }

    //exemplo de metodo para tratar os dados da entidade
    //Collection serve para validar os dados. Deve ser chamada no SERVICE.
    public function getNomeMaiusculo()
    {
        return $this->map(function ($cliente) {
            $cliente['nome'] = ucfirst($cliente['nome']);
            return $cliente;
        });
    }
}
