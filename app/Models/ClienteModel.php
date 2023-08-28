<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ClienteModel extends Model
{
    protected $table = 'cliente';
    protected $fillable = ['nome', 'email', 'telefone', 'responsavel'];

    public static function getAll()
    {
        return self::all();
    }

    public static function show($id)
    {
        return self::find($id);
    }

    public static function store(array $data)
    {
        return self::create($data);
    }

    public static function updateData($id, array $data)
    {
        $cliente = self::find($id);
        if ($cliente) {
            $cliente->update($data);
            return $cliente;
        }
        return null;
    }

    public static function deleteData($id)
    {
        $cliente = self::find($id);
        if ($cliente) {
            return $cliente->delete();
        }
        return false;
    }
}
