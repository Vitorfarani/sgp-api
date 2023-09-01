<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ConhecimentoNivelModel extends Model
{
    protected $table = 'conhecimento_nivel';
    protected $fillable = ['grau', 'multiplicador', 'created_by', 'updated_by','active','deleted_at'];

    public static function getAll()
    {
        return self::where('active', 1)->where('deleted_at', 0)->get();
    }

    public static function show($id)
    {
        return self::find($id);
    }

    public static function store(array $data)
    {
        $record = self::create($data);
        return $record->id;
    }

    public static function updateData($id, array $data)
    {
        $conhecimentoNivel = self::find($id);
        if ($conhecimentoNivel) {
            $conhecimentoNivel->update($data);
            return $conhecimentoNivel;
        }
        return null;
    }
}
