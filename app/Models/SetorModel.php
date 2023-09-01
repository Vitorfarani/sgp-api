<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SetorModel extends Model
{
    protected $table = 'setor';
    protected $fillable = ['nome', 'sigla', 'responsavel', 'subordinacao', 'created_by', 'updated_by', 'active', 'deleted_at'];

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
        $setor = self::find($id);
        if ($setor) {
            $setor->update($data);
            return $setor;
        }
        return null;
    }
}