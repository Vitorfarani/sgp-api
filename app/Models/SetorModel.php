<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SetorModel extends Model
{
    protected $table = 'setor';
    protected $fillable = ['nome', 'sigla', 'responsavel', 'subordinacao', 'created_by', 'updated_by', 'active', 'deleted_at'];
    
}