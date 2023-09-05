<?php

namespace App\Collections;

use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Validator;


class ProjetoResponsavelCollection extends Collection
{
    public function __construct($items = [])
    {
        parent::__construct($items);
    }

    //$this-items = $items
    //objeto $items (dados do form) disponivel para manipulacao com os metodos de Collection
    public function metodoExemploCollectionObject()
    {
        return $this->map(function ($item) {
            $item['nome'] = ucfirst($item['nome']);
            return $item;
        });
    }

    public function validateData()
    {
        $regras = [
            'projeto_id' => 'required|integer',
            'colaborador_id' => 'required|integer',
            'inicio' => 'required|date'
        ];

        $mensagens = [
            'required' => 'O campo :attribute é obrigatório.',
            'integer' => 'O campo :attribute deve ser um número inteiro.',
            'date' => 'O campo :attribute deve ser uma data válida.'
        ];

        $validador = Validator::make($this->items, $regras, $mensagens);

        if ($validador->fails()) {
            return [
                'error' => true,
                'message' => 'Os dados fornecidos não são válidos.',
                'errors' => $validador->errors()
            ];
        }

        return [
            'error' => false,
            'valid_data' => $this->items,
        ];
    }
}
