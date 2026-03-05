<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <title>Tarefas do Designer</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 40px;
        }

        .tarefa {
            border: 1px solid #ccc;
            padding: 15px;
            margin-bottom: 20px;
            border-radius: 8px;
            position: relative;
        }

        .subtarefas {
            margin-top: 10px;
            padding-left: 20px;
        }

        .subtarefa {
            background-color: #f5f5f5;
            padding: 8px;
            margin-bottom: 5px;
            border-radius: 5px;
            position: relative;
        }

        h2 {
            margin: 0;
        }

        .actions {
            position: absolute;
            top: 15px;
            right: 15px;
        }

        .actions form {
            display: inline-block;
            margin-left: 5px;
        }

        .actions button,
        .actions a {
            background-color: #007BFF;
            color: white;
            border: none;
            padding: 5px 10px;
            border-radius: 4px;
            text-decoration: none;
            font-size: 12px;
            cursor: pointer;
        }

        .actions button.delete-btn {
            background-color: #dc3545;
        }

        .actions button:hover,
        .actions a:hover {
            opacity: 0.8;
        }
    </style>
</head>

<body>
    <a href="{{ route('designer.create') }}"
    style="display: inline-block; margin-bottom: 20px; padding: 8px 15px; background-color: #28a745; color: white; border-radius: 5px; text-decoration: none;">
    + Criar Nova Tarefa
    </a>
    <h1>Lista de Tarefas</h1>

    @forelse($designer as $tarefa)

    <div class="tarefa">
        <h2>{{ $tarefa->titulo }}</h2>

        <div class="actions">
            <a href="{{ route('designer.edit', $tarefa->id) }}">Editar</a>

            <form action="{{ route('designer.destroy', $tarefa->id) }}" method="POST" onsubmit="return confirm('Tem certeza que deseja excluir esta tarefa?');">
                @csrf
                @method('DELETE')
                <button type="submit" class="delete-btn">Excluir</button>
            </form>
        </div>

        <p><strong>Descrição:</strong> {{ $tarefa->descricao }}</p>
        <p><strong>Prazo:</strong> {{ $tarefa->prazo }}</p>
        <p><strong>Status:</strong> {{ $tarefa->status }}</p>
        <p><strong>Prioridade:</strong> {{ $tarefa->prioridade }}</p>

        <div class="subtarefas">
            <h4>Subtarefas:</h4>

            @forelse($tarefa->subtarefas as $subtarefa)
            <div class="subtarefa">
                <strong>{{ $subtarefa->titulo }}</strong><br>
                {{ $subtarefa->descricao }}<br>
                Prazo: {{ $subtarefa->prazo }} |
                Status: {{ $subtarefa->status }} |
                Prioridade: {{ $subtarefa->prioridade }}

                <div class="actions" style="top: 8px; right: 8px;">
                    <a href="{{ route('designer.edit', $subtarefa->id) }}">Editar</a>

                    <form action="{{ route('designer.destroy', $subtarefa->id) }}" method="POST" onsubmit="return confirm('Tem certeza que deseja excluir esta subtarefa?');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="delete-btn">Excluir</button>
                    </form>
                </div>
            </div>
            @empty
            <p>Nenhuma subtarefa cadastrada.</p>
            @endforelse

        </div>
    </div>

    @empty
    <p>Nenhuma tarefa encontrada.</p>
    @endforelse

</body>

</html>