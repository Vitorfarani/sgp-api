<?php

namespace App\Models;

use App\Models\AbstractModel;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ProjetoConhecimentoModel extends AbstractModel
{
    protected $table = 'projeto_conhecimento';
    protected $fillable = ['projeto_id','conhecimento_id', 'created_by', 'updated_by', 'active', 'deleted_at'];

    public function projeto()
    {
        return $this->belongsTo(ProjetoModel::class, 'projeto_id');
    }

    public function conhecimento(): BelongsTo
    {
        return $this->belongsTo(ConhecimentoModel::class, 'conhecimento_id');
    }
}
