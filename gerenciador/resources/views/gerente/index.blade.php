<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Painel do Gerente</title>
    <style>
        body { font-family: Arial; margin: 40px; background-color: #f4f6f9; }
        h1 { margin-bottom: 25px; }
        .projeto { background:white; padding:20px; margin-bottom:25px; border-radius:10px; box-shadow:0 2px 6px rgba(0,0,0,0.08); position:relative;}
        .projeto h2 { margin-top:0; }
        .actions { position:absolute; top:20px; right:20px; }
        .actions a, .actions button { padding:6px 10px; border-radius:5px; font-size:12px; margin-left:5px; border:none; cursor:pointer; text-decoration:none; }
        .btn-config { background-color: #ffc107; color:white; }
        .btn-create { background-color: #28a745; color:white; }
        .btn-add-sub { background-color: #17a2b8; color:white; } /* botão de subtarefa */
        .tarefas { margin-top:15px; padding-left:15px; }
        .tarefa { background:#f1f1f1; padding:12px; border-radius:6px; margin-bottom:10px; position:relative; }
        .subtarefas { margin-top:8px; padding-left:20px; }
        .subtarefa { background:#e9ecef; padding:6px; border-radius:4px; margin-bottom:5px; font-size:13px; position:relative;}
        .btn-edit { background-color: #007bff; color:white; }
        .btn-delete { background-color: #dc3545; color:white; }
    </style>
</head>
<body>

<h1>Painel do Gerente</h1>

@forelse($gerente as $projeto)
<div class="projeto">
    <h2>{{ $projeto->nome }}</h2>
    <p><strong>Descrição:</strong> {{ $projeto->descricao }}</p>

    <div class="actions">
        <a href="{{ route('gerente.config', $projeto->id) }}" class="btn-config">Configurar Projeto</a>
        <a href="{{ route('gerente.create', $projeto->id) }}" class="btn-create">+ Criar Tarefa</a>
    </div>

    <div class="tarefas">
        <h4>Tarefas:</h4>
        @forelse($projeto->tarefas as $tarefa)
            <div class="tarefa">
                <strong>{{ $tarefa->titulo }}</strong><br>
                {{ $tarefa->descricao }}<br>
                Prazo: {{ $tarefa->prazo }} | Status: {{ $tarefa->status }} | Prioridade: {{ $tarefa->prioridade }}

                <div class="actions" style="top:8px; right:8px;">
                    <a href="{{ route('gerente.editTask', $tarefa->id) }}" class="btn-edit">Editar</a>
                    <form action="{{ route('gerente.destroyTask', $tarefa->id) }}" method="POST" style="display:inline;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn-delete"
                            onclick="return confirm('Deseja realmente excluir esta tarefa?')">Excluir</button>
                    </form>
                    <!-- Botão de adicionar subtarefa -->
                    <a href="{{ route('gerente.createSubtask', $tarefa->id) }}" class="btn-add-sub">+ Subtarefa</a>
                </div>

                @if($tarefa->subtarefas->count() > 0)
                    <div class="subtarefas">
                        <strong>Subtarefas:</strong>
                        @foreach($tarefa->subtarefas as $subtarefa)
                            <div class="subtarefa">
                                {{ $subtarefa->titulo }} — {{ $subtarefa->status }}
                                <div class="actions" style="top:2px; right:2px;">
                                    <a href="{{ route('gerente.editSubtask', $subtarefa->id) }}" class="btn-edit">Editar</a>
                                    <form action="{{ route('gerente.destroySubtask', $subtarefa->id) }}" method="POST" style="display:inline;">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn-delete"
                                            onclick="return confirm('Deseja realmente excluir esta subtarefa?')">Excluir</button>
                                    </form>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
        @empty
            <p>Nenhuma tarefa cadastrada neste projeto.</p>
        @endforelse
    </div>
</div>
@empty
<p>Nenhum projeto cadastrado.</p>
@endforelse

</body>
</html>