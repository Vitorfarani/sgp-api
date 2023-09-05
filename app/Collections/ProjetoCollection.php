<?php

namespace App\Collections;

use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Validator;

class ProjetoCollection extends Collection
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
        $rules = [
            'cliente_id' => 'required|integer',
            'setor_cliente_id' => 'required|integer',
            'projeto_status_id' => 'required|integer',
            'projeto_fase_id' => 'required|integer',
            'contato_nome' => 'nullable|string|max:225',
            'contato_email' => 'nullable|string|email|max:155',
            'contato_telefone' => 'nullable|string|max:45',
            'nome' => 'required|string|max:150',
            'descricao' => 'required|string|max:255',
            'sei' => 'nullable|string|max:45'
        ];

        $messages = [
            'required' => 'O campo :attribute é obrigatório.',
            'integer' => 'O campo :attribute deve ser um número inteiro.',
            'max' => 'O campo :attribute não pode ter mais de :max caracteres.',
            'email' => 'O campo :attribute deve ser um endereço de e-mail válido.',
        ];

        $validator = Validator::make($this->items, $rules, $messages);

        if ($validator->fails()) {
            return [
                'error' => true,
                'message' => 'Os dados fornecidos não são válidos.',
                'errors' => $validator->errors(),
            ];
        }

        return [
            'error' => false,
            'valid_data' => $this->items,
        ];
    }
}
