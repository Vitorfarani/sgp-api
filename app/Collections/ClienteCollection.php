<?php

namespace App\Collections;

use Illuminate\Support\Collection;

class ClienteCollection extends Collection
{
    public function __construct($items = [])
    {
        parent::__construct($items);
    }

    public function getNomeMaiusculo()
    {
        return $this->map(function ($cliente) {
            $cliente['nome'] = ucfirst($cliente['nome']);
            return $cliente;
        });
    }
}
