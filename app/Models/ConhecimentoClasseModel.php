<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ConhecimentoClasseModel extends AbstractModel
{
    protected $table = 'conhecimento_classe';
    protected $fillable = ['nome', 'created_by', 'updated_by','active','deleted_at'];
}
