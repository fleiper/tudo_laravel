<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Tarefa;
use App\Models\Projeto;
use App\Models\User;
use App\Models\Subtarefa;

class DevController extends Controller
{

    public function index()
    {
        $tarefas = Tarefa::with('subtarefas')->get();

        return view('dev.index', compact('tarefas'));
    }
    public function create()
{
    $projetos = Projeto::all();
    $usuarios = User::all(); // se também usar responsável

    return view('dev.create', compact('projetos', 'usuarios'));
}
    public function createTarefa($id)
    {
        $tarefa = Tarefa::findOrFail($id);
        $usuarios = User::all();

        return view('dev.createTarefa', compact('tarefa', 'usuarios'));
    }

    public function store(Request $request)
    {
        Tarefa::create($request->all());
        return redirect()->route('dev.index');
    }
    public function storeSubtarefa(Request $request)
    {
        Subtarefa::create($request->all());

        return redirect()->route('dev.index');
    }
    public function edit($id)
    {

        $tarefa = Tarefa::findOrFail($id);

        $projetos = Projeto::all();
        $usuarios = User::all(); // se estiver usando responsável

        return view('dev.edit', compact('tarefa', 'projetos', 'usuarios'));
    }

    public function editTarefa($id)
    {

        $subtarefa = Subtarefa::findOrFail($id);

        $tarefas = Tarefa::all();
        $usuarios = User::all();

        return view('dev.editTarefa', compact('subtarefa', 'tarefas', 'usuarios'));
    }
    public function update(Request $request, string $id)
    {
        $data = [
            'titulo' => $request->titulo,
            'descricao' => $request->descricao,
            'prazo' => $request->prazo,
            'status' => $request->status,
            'prioridade' => $request->prioridade,
        ];

        // Se existir subtarefa com esse ID → atualiza subtarefa
        if (Subtarefa::where('id', $id)->exists()) {

            $data['tarefa_id'] = $request->tarefa_id;
            $data['responsible_id'] = $request->responsible_id;

            Subtarefa::where('id', $id)->update($data);
        } else {

            $data['projetos_id'] = $request->projetos_id;
            $data['responsible_id'] = $request->responsible_id;

            Tarefa::where('id', $id)->update($data);
        }

        return redirect()->route('dev.index');
    }
    public function destroy($id)
{
    if (Subtarefa::where('id', $id)->exists()) {
        Subtarefa::where('id', $id)->delete();
    } else {
        Tarefa::where('id', $id)->delete();
    }

    return redirect()->route('dev.index');
}
}