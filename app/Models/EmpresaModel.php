<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EmpresaModel extends Model
{
    protected $table = 'empresa';
    protected $fillable = ['nome', 'endereco', 'created_by', 'updated_by','active','deleted_at'];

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
        $empresa = self::find($id);
        if ($empresa) {
            $empresa->update($data);
            return $empresa;
        }
        return null;
    }
}
