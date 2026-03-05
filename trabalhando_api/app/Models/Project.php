<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Users;

class Project extends Model
{
    protected $fillable = [
        'nome',
        'descricao',
        'manager_id', // necessário para atribuição em massa
    ];

    // Relacionamento com o gerente (user)
    public function manager()
    {
        return $this->belongsTo(Users::class, 'manager_id');
    }
}