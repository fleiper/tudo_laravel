<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\User;


class Subtarefa extends Model
{
     protected $fillable = [
        "titulo",
        "descricao",
        "prazo",
        "status",
        "prioridade",
        // chave estrangeira para a tarefa principal
        "tarefa_id",
        "responsible_id",
    
    ];
    // Relacionamento com a tarefa pai
    public function tarefa()
    {
        return $this->belongsTo(Tarefa::class, 'tarefa_id');
    }

    // Relacionamento com responsável (usuário)
    public function responsible()
    {
        return $this->belongsTo(User::class, 'responsible_id');
    }
}
