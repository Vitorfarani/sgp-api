<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ClienteModel extends AbstractModel
{
    protected $table = 'cliente';
    protected $fillable = ['nome', 'email', 'telefone', 'responsavel'];

}
