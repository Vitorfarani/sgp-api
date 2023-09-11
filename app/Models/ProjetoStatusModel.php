<?php

namespace App\Models;

class ProjetoStatusModel extends AbstractModel
{
    protected $table = 'projeto_status';
    protected $fillable = ['nome', 'created_by', 'updated_by','active','deleted_at'];
}
