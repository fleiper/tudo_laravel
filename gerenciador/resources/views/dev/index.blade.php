<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <title>Painel de Tarefas</title>
    <style>
        body {
            font-family: Arial;
            margin: 40px;
            background: #f4f6f9;
        }

        h1 {
            margin-bottom: 25px;
        }

        .btn {
            padding: 6px 10px;
            border-radius: 5px;
            font-size: 12px;
            text-decoration: none;
            color: white;
            margin-left: 5px;
        }

        .btn-add {
            background: #28a745;
        }

        .btn-edit {
            background: #007bff;
        }

        .btn-delete {
            background: #dc3545;
            border: none;
            cursor: pointer;
        }

        .tarefa {
            background: white;
            padding: 20px;
            margin-bottom: 20px;
            border-radius: 10px;
            box-shadow: 0 2px 6px rgba(0, 0, 0, 0.08);
            position: relative;
        }

        .subtarefas {
            margin-top: 15px;
            padding-left: 20px;
        }

        .subtarefa {
            background: #e9ecef;
            padding: 8px;
            border-radius: 6px;
            margin-bottom: 8px;
            position: relative;
        }

        .actions {
            position: absolute;
            top: 10px;
            right: 10px;
        }
    </style>
</head>

<body>

    <h1>Lista de Tarefas</h1>

    <a href="{{ route('dev.create') }}" class="btn btn-add">+ Nova Tarefa</a>

    @forelse($tarefas as $tarefa)
    <div class="tarefa">

        <strong>{{ $tarefa->titulo }}</strong><br>
        {{ $tarefa->descricao }}<br>
        Prazo: {{ $tarefa->prazo }} |
        Status: {{ $tarefa->status }} |
        Prioridade: {{ $tarefa->prioridade }}

        <div class="actions">
            <a href="{{ route('dev.edit', $tarefa->id) }}" class="btn btn-edit">Editar</a>
            <a href="{{ route('dev.createTarefa', $tarefa->id) }}" class="btn btn-add">+ Subtarefa</a>
        </div>

        {{-- Subtarefas --}}
        @if($tarefa->subtarefas->count() > 0)
        <div class="subtarefas">
            <strong>Subtarefas:</strong>

            @foreach($tarefa->subtarefas as $sub)
            <div class="subtarefa">
                {{ $sub->titulo }} — {{ $sub->status }}

                <div class="actions" style="top:5px; right:5px;">
                    <a href="{{ route('dev.editTarefa', $sub->id) }}">
                        Editar
                    </a>
                    <form action="{{ route('dev.destroy', $sub->id) }}"
                        method="POST"
                        style="display:inline;">
                        @csrf
                        @method('DELETE')
                        <button type="submit"
                            class="btn-delete"
                            onclick="return confirm('Excluir esta subtarefa?')">
                            Excluir
                        </button>
                    </form>
                </div>

            </div>
            @endforeach
        </div>
        @endif

    </div>
    @empty
    <p>Nenhuma tarefa cadastrada.</p>
    @endforelse

</body>

</html>