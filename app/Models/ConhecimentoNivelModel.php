<?php

namespace App\Models;

class ConhecimentoNivelModel extends AbstractModel
{
    protected $table = 'conhecimento_nivel';
    protected $fillable = ['grau', 'multiplicador', 'created_by', 'updated_by','active','deleted_at'];
}
