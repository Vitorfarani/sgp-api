<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ConhecimentoClasseModel extends Model
{
    protected $table = 'conhecimento_classe';
    protected $fillable = ['nome', 'created_by', 'updated_by','active','deleted_at'];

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

    public function conhecimentoModels() : HasMany
    {
        return $this->hasMany(ConhecimentoModel::class);
    }
}
