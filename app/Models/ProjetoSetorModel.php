<?php

namespace App\Models;

use App\Models\AbstractModel;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ProjetoSetorModel extends AbstractModel
{
    protected $table = 'projeto_setor';
    protected $fillable = ['projeto_id','setor_id','inicio','fim','created_by', 'updated_by', 'active', 'deleted_at'];

    public function projeto()
    {
        return $this->belongsTo(ProjetoModel::class, 'projeto_id');
    }

    public function setor(): BelongsTo
    {
        return $this->belongsTo(SetorModel::class, 'setor_id');
    }
}
