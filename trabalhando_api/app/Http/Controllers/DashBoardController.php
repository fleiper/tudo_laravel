<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Project;
use App\Models\Task;

class DashboardController extends Controller
{
    public function index()
    {
        $totalProjetos = Project::count();
        $totalTarefas = Task::count();
        $tarefasConcluidas = Task::where('status', 'concluida')->count();

        return view('dashboard', compact(
            'totalProjetos',
            'totalTarefas',
            'tarefasConcluidas'
        ));
    }
}