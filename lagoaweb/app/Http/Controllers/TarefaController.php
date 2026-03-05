<?php
namespace App\Http\Controllers;

use App\Models\Tarefa;
use Illuminate\Http\Request;

class TarefaController extends Controller
{
    public function index()
    {
        return Tarefa::with('subtarefas')->get();
    }

    public function store(Request $request)
    {
        $tarefa = Tarefa::create($request->all());
        return response()->json($tarefa, 201);
    }

    public function show($id)
    {
        return Tarefa::with('subtarefas')->findOrFail($id);
    }

    public function update(Request $request, $id)
    {
        $tarefa = Tarefa::findOrFail($id);
        $tarefa->update($request->all());

        return response()->json($tarefa);
    }

    public function destroy($id)
    {
        Tarefa::destroy($id);
        return response()->json(['mensagem' => 'Tarefa deletada']);
    }
}