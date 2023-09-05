<?php

namespace App\Models;

use App\Models\AbstractModel;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ProjetoModel extends AbstractModel
{
    protected $table = 'projeto';
    protected $fillable = [
        'cliente_id', 'projeto_status_id', 'projeto_fase_id',
        'contato_nome', 'contato_email', 'contato_telefone',
        'nome', 'descricao', 'sei',
        'hml_banco', 'hml_ip', 'prd_banco', 'prd_ip', 'hml_servidor', 'repositorio',
        'created_by', 'updated_by', 'active'
    ];

    public function cliente(): BelongsTo
    {
        return $this->belongsTo(ClienteModel::class, 'cliente_id');
    }

    public function projetoSetor(): BelongsTo
    {
        return $this->belongsTo(SetorModel::class, 'setor_id');
    }

    public function projetoStatus(): BelongsTo
    {
        return $this->belongsTo(ProjetoStatusModel::class, 'projeto_status_id');
    }

    public function projetoFase(): BelongsTo
    {
        return $this->belongsTo(ProjetoFaseModel::class, 'projeto_fase_id');
    }
}
