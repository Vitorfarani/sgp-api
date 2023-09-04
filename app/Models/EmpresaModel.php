<?php

namespace App\Models;
use Exception;

class EmpresaModel extends AbstractModel
{
    protected $table = 'empresa';
    protected $fillable = ['nome', 'endereco', 'created_by', 'updated_by','active','deleted_at'];
}
