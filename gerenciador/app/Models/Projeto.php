<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use app\Models\User;

class Projeto extends Model

{
protected $fillable = [
    'titulo',
    'descricao',
    'manager_id'
];

    // Relacionamento com o gerente (user)
    public function manager()
    {
        return $this->belongsTo(User::class, 'manager_id');
    }
        public function tarefas()
    {
        return $this->hasMany(Tarefa::class, 'projetos_id');
    }

}
