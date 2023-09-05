<?php

namespace App\Collections;

use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Validator;

class SetorCollection extends Collection
{
    public function __construct($items = [])
    {
        parent::__construct($items);
    }

    public function metodoExemploCollectionObject()
    {
        return $this->map(function ($setor) {
            $setor['nome'] = ucfirst($setor['nome']);
            return $setor;
        });
    }

    public function validateData($update = false)
    {
        $regras = [
            'nome' => 'required|string|max:45|unique:setor,nome' . ($update ? ',' . $this->items['id'] : ''),
            'sigla' => 'required|string|max:45|unique:setor,sigla' . ($update ? ',' . $this->items['id'] : ''),
            'responsavel_id' => 'nullable|exists:colaborador,id',
            'subordinacao_id' => 'nullable|exists:setor,id'
        ];

        $mensagens = [
            'required' => 'O campo :attribute é obrigatório.',
            'unique' => 'O campo :attribute já está em uso .',
            'max' => 'O campo :attribute não pode ter mais de :max caracteres.',
            'exists' => 'O campo :attribute não é válido'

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