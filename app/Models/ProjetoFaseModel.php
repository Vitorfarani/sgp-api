<?php

namespace App\Models;

class ProjetoFaseModel extends AbstractModel
{
    protected $table = 'projeto_fase';
    protected $fillable = ['nome', 'created_by', 'updated_by','active','deleted_at'];
}
