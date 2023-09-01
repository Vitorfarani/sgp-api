<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ConhecimentoModel extends AbstractModel
{
    protected $table = 'conhecimento';
    protected $fillable = ['nome','descricao', 'dificuldade', 'created_by', 'updated_by','active'];
    
    protected $hidden = ['conhecimento_classe_id', 'conhecimento_nivel_id'];
 
    
    public function conhecimentoClasse() : BelongsTo
    {
        return $this->belongsTo(ConhecimentoClasseModel::class, 'conhecimento_classe_id');
    }
    public function conhecimentoNivel() : BelongsTo
    {
        return $this->belongsTo(ConhecimentoNivelModel::class, 'conhecimento_nivel_id');
    }
}
