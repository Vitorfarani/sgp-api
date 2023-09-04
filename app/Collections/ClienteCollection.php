<?php

namespace App\Collections;

use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Validator;

class ClienteCollection extends Collection
{
    public function __construct($items = [])
    {
        parent::__construct($items);
    }

    //$this-items = $items
    //objeto $items (dados do form) disponivel para manipulacao com os metodos de Collection
    public function metodoExemploCollectionObject()
    {
        return $this->map(function ($cliente) {
            $cliente['nome'] = ucfirst($cliente['nome']);
            return $cliente;
        });
    }

    public function validateData()
    {
        $regras = [
            'nome' => 'required|string|max:155',
            'email' => 'required|email|max:155',
            'telefone' => 'required|string|max:45',
            'responsavel' => 'required|string|max:155',
        ];

        $mensagens = [
            'required' => 'O campo :attribute é obrigatório.',
            'max' => 'O campo :attribute não pode ter mais de :max caracteres.',
            'email' => 'O campo :attribute deve ser um endereço de e-mail válido.',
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
            'dados_validos' => $this->items,
        ];
    }
}
