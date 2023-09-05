<?php

namespace App\Models;

use App\Models\AbstractModel;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ProjetoResponsavelModel extends AbstractModel
{
    protected $table = 'projeto_responsavel';
    protected $fillable = ['projeto_id','colaborador_id','inicio','fim','created_by', 'updated_by', 'active', 'deleted_at'];

    public function projeto()
    {
        return $this->belongsTo(ProjetoModel::class, 'projeto_id');
    }

    public function responsavel(): BelongsTo
    {
        return $this->belongsTo(ColaboradorModel::class, 'colaborador_id');
    }
}
