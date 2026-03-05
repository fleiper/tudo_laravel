<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Subtasks extends Model
{
    protected $fillable = [
        "titulo",
        "descricao",
        "prazo",
        "status",
        "prioridade",
        "project_id",
        "responsible_id",
    
    ];
    // Relacionamento com projeto
    public function tasks()
    {
        return $this->belongsTo(Task::class);
    }

    // Relacionamento com responsável (usuário)
    public function responsible()
    {
        return $this->belongsTo(Users::class, 'responsible_id');
    }
}
