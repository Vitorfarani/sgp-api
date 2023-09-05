<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;


class SetorModel extends Model
{
    protected $table = 'setor';
    protected $fillable = ['nome', 'sigla', 'responsavel_id', 'subordinacao_id', 'created_by', 'updated_by', 'active', 'deleted_at'];

    protected $hidden = ['responsavel_id', 'subordinacao_id'];

}