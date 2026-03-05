<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\User;
use App\Models\Projeto;
use App\Models\Subtarefa;

class Tarefa extends Model
{

protected $fillable = [
    'titulo',
    'descricao',
    'prazo',
    'status',
    'prioridade',
    'projetos_id',
    'responsible_id', // ✅ importante
];
      // Relacionamento com projeto
    public function projeto()
    {
    
    return $this->belongsTo(Projeto::class, 'projetos_id');

    }

    // Relacionamento com responsável (usuário)
    public function responsible()
    {
        return $this->belongsTo(User::class, 'responsible_id');
    }

    // Subtarefas relacionadas
    public function subtarefas()
    {
        return $this->hasMany(Subtarefa::class);
    }
}
