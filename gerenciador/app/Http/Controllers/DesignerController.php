<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Tarefa;

class DesignerController extends Controller
{
    public function index()
    {
        $designer = Tarefa::with('subtarefas')->get();
        return view('designer.index', ['designer' => $designer]);
    }
    public function create()
    {
        return view('designer.create');
    }
    public function store(Request $request)
    {
        Tarefa::create($request->all());
        return redirect()->route('designer.index');
    }
    public function edit($id)
    {
        $tarefa = Tarefa::find($id); // pega a tarefa pelo id

        if (!$tarefa) {
            return redirect()->route('designer.index')->with('error', 'Tarefa não encontrada.');
        }

        // Passa a variável com o mesmo nome que a view espera: $tarefa
        return view('designer.edit', compact('tarefa'));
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
        Tarefa::where('id', $id)->update($data);
        return redirect()->route('designer.index');
    }
    public function destroy($id)
    {
        Tarefa::where('id', $id)->delete();
        return redirect()->route('designer.index');
    }
}
