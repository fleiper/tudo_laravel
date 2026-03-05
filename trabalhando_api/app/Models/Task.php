<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Project;
use App\Models\Users;

class Task extends Model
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
    public function project()
    {
        return $this->belongsTo(Project::class);
    }

    // Relacionamento com responsável (usuário)
    public function responsible()
    {
        return $this->belongsTo(Users::class, 'responsible_id');
    }

    // Subtasks relacionadas
    public function subtasks()
    {
        return $this->hasMany(Subtasks::class);
    }
}
