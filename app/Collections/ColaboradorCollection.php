<?php

namespace App\Collections;

use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Validator;
use LaravelLegends\PtBrValidator\Rules\Cpf;


class ColaboradorCollection extends Collection
{
    public function __construct($items = [])
    {
        parent::__construct($items);
    }

    public function metodoExemploCollectionObject()
    {
        return $this->map(function ($colaborador) {
            $colaborador['nome'] = ucfirst($colaborador['nome']);
            return $colaborador;
        });
    }

    public function validateData($update = false)
    {
        $regras = [
            'nome' => 'required|string|max:150|unique:colaborador,nome' . ($update ? ',' . $this->items['id'] : ''),
            'email' => 'required|email|string|max:150|unique:colaborador,email' . ($update ? ',' . $this->items['id'] : ''),
            'cpf' => ['required', 'string', 'size:11', 'unique:colaborador,cpf' . ($update ? ',' . $this->items['id'] : ''), new Cpf],


            'pr' => 'required|string|max:45|unique:colaborador,pr' . ($update ? ',' . $this->items['id'] : ''),
            'nascimento' => 'required|date',
            'setor_id' => 'nullable|exists:setor,id',
            // 'created_by' => 'nullable|string|max:255',
            // 'updated_by' => 'nullable|string|max:255',
            // 'active' => 'required|boolean',
        ];


        $mensagens = [
            'required' => 'O campo :attribute é obrigatório.',
            'unique' => 'O campo :attribute já está em uso.',
            'max' => 'O campo :attribute não pode ter mais de :max caracteres.',
            'date' => 'O campo :attribute deve ser uma data válida.',
            'exists' => 'O campo :attribute não é válido.',
            'size' => 'O campo :attribute deve ter :size dígitos.',
            'email' => 'O :attribute não é válido'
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