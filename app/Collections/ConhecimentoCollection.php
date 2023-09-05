<?php

namespace App\Collections;

use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Validator;

class ConhecimentoCollection extends Collection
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
            'nome' => 'required|string|max:155',
            'descricao' => 'required|string|max:155',
            'dificuldade' => 'required|numeric',
            'conhecimento_classe_id' => 'required|integer',
            'conhecimento_nivel_id' => 'required|integer' 
        ];

        $mensagens = [
            'required' => 'O campo :attribute é obrigatório.',
            'max' => 'O campo :attribute não pode ter mais de :max caracteres.',
            'numeric' => 'O campo :attribute deve ser um número.'
        ];

        $validador = Validator::make($this->items, $regras, $mensagens);

        if ($validador->fails()) {
            return [
                'error' => true,
                'message' => 'Os dados fornecidos não são válidos.',
                'errors' => $validador->errors(),
            ];
        }

        return [
            'error' => false,
            'valid_data' => $this->items,
        ];
    }
}
