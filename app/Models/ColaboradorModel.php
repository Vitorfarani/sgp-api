<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;


class ColaboradorModel extends Model
{
    protected $table = 'colaborador';
    protected $fillable = ['nome', 'email', 'cpf', 'pr', 'nascimento', 'setor_id', 'created_by', 'updated_by', 'active', 'deleted_at'];

    protected $hidden = ['setor_id'];

}