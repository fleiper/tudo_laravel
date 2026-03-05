<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Projeto;
use App\Models\Tarefa;
use App\Models\Subtarefa;



class GerenteController extends Controller
{
    public function index()
    {
        //vizualizar em projetos todas as tarefas e subtarefas
        $gerente = Projeto::with('tarefas.subtarefas')->get();
        return view('gerente.index', ['gerente' => $gerente]);
    }

    public function create()
    {
        //cria tarefa e subtarefa
        return view('gerente.create');
    }

    public function store(Request $request)
    {
        Projeto::create($request->all());
        return redirect()->route('gerente.index');
    }

    public function edit($id)
    {
        $projeto = Projeto::find($id);
        if (!$projeto) {
            return redirect()->route('gerente.index')->with('error', 'Projeto não encontrado.');
        }
        return view('gerente.edit',  compact('projeto'));
    }

    public function update(Request $request, $id)
    {
        $data = $request->only([
            'titulo',
            'descricao',
            'prazo',
            'status',
            'prioridade',
            'manager_id', // alterado de responsavel para manager_id
            'projeto_id'
        ]);

        Projeto::where('id', $id)->update($data);
        return redirect()->route('gerente.index');
    }

    public function destroy($id)
    {
        Projeto::where('id', $id)->delete();
        return redirect()->route('gerente.index');
    }


    //chatgpt
    // Form para criar tarefa vinculada a projeto
    public function createTask($projeto_id)
    {
        $projeto = Projeto::find($projeto_id);
        if (!$projeto) {
            return redirect()->route('gerente.index')->with('error', 'Projeto não encontrado.');
        }
        return view('gerente.create', compact('projeto'));
    }

    // Salvar tarefa
    public function storeTask(Request $request)
    {
        $request->validate([
            'titulo' => 'required|string|max:255',
            'descricao' => 'required|string',
            'prazo' => 'required|date',
            'status' => 'required|in:a_fazer,em_andamento,concluida',
            'prioridade' => 'required|in:alta,media,baixa',
            'projetos_id' => 'required|exists:projetos,id',
            'responsible_id' => 'required|exists:users,id', // ✅ obrigatório
        ]);

        Tarefa::create($request->all());
        return redirect()->route('gerente.index')->with('success', 'Tarefa criada com sucesso.');
    }

    // Editar tarefa
    public function editTask($id)
    {
        $tarefa = Tarefa::find($id);
        if (!$tarefa) {
            return redirect()->route('gerente.index')->with('error', 'Tarefa não encontrada.');
        }
        return view('gerente.editTask', compact('tarefa'));
    }

    // Atualizar tarefa
    public function updateTask(Request $request, $id)
    {
        $data = $request->only(['titulo', 'descricao', 'prazo', 'status', 'prioridade', 'responsavel', 'projeto_id']);
        Tarefa::where('id', $id)->update($data);
        return redirect()->route('gerente.index')->with('success', 'Tarefa atualizada com sucesso.');
    }

    // Deletar tarefa
    public function destroyTask($id)
    {
        // Se quiser proteger exclusão quando subtarefas existirem, implemente aqui a lógica
        $tarefa = Tarefa::find($id);
        if ($tarefa && $tarefa->subtarefas()->count() > 0) {
            return redirect()->route('gerente.index')->with('error', 'Não é possível excluir uma tarefa que possui subtarefas.');
        }
        Tarefa::where('id', $id)->delete();
        return redirect()->route('gerente.index')->with('success', 'Tarefa deletada com sucesso.');
    }

    // ===================== SUBTAREFAS ===================== //

    // Editar subtarefa
    public function editSubtask($id)
    {
        $subtarefa = Subtarefa::find($id);
        if (!$subtarefa) {
            return redirect()->route('gerente.index')->with('error', 'Subtarefa não encontrada.');
        }
        return view('gerente.editSubtask', compact('subtarefa'));
    }

    // Atualizar subtarefa
    public function updateSubtask(Request $request, $id)
    {
        $data = $request->only(['titulo', 'descricao', 'prazo', 'status', 'prioridade', 'responsavel', 'tarefa_id']);
        Subtarefa::where('id', $id)->update($data);
        return redirect()->route('gerente.index')->with('success', 'Subtarefa atualizada com sucesso.');
    }

    // Deletar subtarefa
    public function destroySubtask($id)
    {
        Subtarefa::where('id', $id)->delete();
        return redirect()->route('gerente.index')->with('success', 'Subtarefa deletada com sucesso.');
    }

    public function config($id)
    {
        // Buscar o projeto pelo ID
        $projeto = Projeto::findOrFail($id); // Garante que existe ou lança 404

        // Retorna a view passando a variável $projeto
        return view('gerente.config', compact('projeto'));
    }
    // Exibir formulário para criar subtarefa
    public function createSubtask($tarefa_id)
    {
        $tarefa = Tarefa::findOrFail($tarefa_id);
        return view('gerente.createSubtask', compact('tarefa'));
    }

    // Salvar nova subtarefa
    public function storeSubtask(Request $request)
    {
        $request->validate([
            'titulo' => 'required|string|max:255',
            'descricao' => 'required|string',
            'prazo' => 'required|date',
            'status' => 'required|in:a_fazer,em_andamento,concluida',
            'prioridade' => 'required|in:alta,media,baixa',
            'tarefa_id' => 'required|exists:tarefas,id',
            'responsible_id' => 'required|exists:users,id'
        ]);

        Subtarefa::create([
            'titulo' => $request->titulo,
            'descricao' => $request->descricao,
            'prazo' => $request->prazo,
            'status' => $request->status,
            'prioridade' => $request->prioridade,
            'tarefa_id' => $request->tarefa_id,
            'responsible_id' => $request->responsible_id,
        ]);

        return redirect()->route('gerente.editTask', $request->tarefa_id)
                         ->with('success', 'Subtarefa criada com sucesso!');
    }
}
