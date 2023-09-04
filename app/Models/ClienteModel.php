<?php

namespace App\Models;
use Exception;

class ClienteModel extends AbstractModel
{
    protected $table = 'cliente';
    protected $fillable = ['nome', 'email', 'telefone', 'responsavel'];
}
