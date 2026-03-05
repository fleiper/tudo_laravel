{{-- resources/views/gerente/editSubtask.blade.php --}}
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Subtarefa</title>
    <style>
        /* Reset básico */
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
            font-family: Arial, sans-serif;
        }

        body {
            background-color: #f4f6f8;
            padding: 20px;
        }

        .container {
            max-width: 600px;
            margin: 0 auto;
            background-color: #fff;
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0 4px 8px rgba(0,0,0,0.05);
        }

        h1 {
            text-align: center;
            margin-bottom: 20px;
            color: #333;
        }

        /* Feedback */
        .feedback {
            padding: 12px 16px;
            margin-bottom: 20px;
            border-radius: 4px;
            font-weight: bold;
        }

        .success {
            background-color: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }

        .error {
            background-color: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }

        form label {
            display: block;
            margin-bottom: 6px;
            color: #555;
            font-weight: 600;
        }

        form input[type="text"],
        form input[type="number"],
        form input[type="date"],
        form select,
        form textarea {
            width: 100%;
            padding: 10px 12px;
            margin-bottom: 16px;
            border: 1px solid #ccc;
            border-radius: 4px;
            font-size: 14px;
            transition: border-color 0.3s;
        }

        form input:focus,
        form select:focus,
        form textarea:focus {
            border-color: #007BFF;
            outline: none;
        }

        textarea {
            resize: vertical;
            min-height: 100px;
        }

        .buttons {
            display: flex;
            justify-content: flex-end;
            gap: 10px;
        }

        .btn {
            padding: 10px 20px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-weight: 600;
            transition: background-color 0.3s;
        }

        .btn-primary {
            background-color: #007BFF;
            color: #fff;
        }

        .btn-primary:hover {
            background-color: #0056b3;
        }

        .btn-secondary {
            background-color: #6c757d;
            color: #fff;
        }

        .btn-secondary:hover {
            background-color: #5a6268;
        }

        @media (max-width: 480px) {
            .buttons {
                flex-direction: column;
            }

            .btn {
                width: 100%;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Editar Subtarefa</h1>

        {{-- Feedback de erro ou sucesso --}}
        @if(session('success'))
            <div class="feedback success">
                {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div class="feedback error">
                {{ session('error') }}
            </div>
        @endif

        <form action="{{ route('gerente.updateSubtask', $subtarefa->id) }}" method="POST">
            @csrf
            @method('PUT')

            <label for="titulo">Título</label>
            <input type="text" id="titulo" name="titulo" required placeholder="{{ $subtarefa->titulo }}" value="{{ old('titulo', $subtarefa->titulo) }}">

            <label for="descricao">Descrição</label>
            <textarea id="descricao" name="descricao" required>{{ old('descricao', $subtarefa->descricao) }}</textarea>

            <label for="prazo">Prazo</label>
            <input type="date" id="prazo" name="prazo" required value="{{ old('prazo', $subtarefa->prazo) }}">

            <label for="status">Status</label>
            <select id="status" name="status" required>
                <option value="a_fazer" {{ $subtarefa->status == 'a_fazer' ? 'selected' : '' }}>A Fazer</option>
                <option value="em_andamento" {{ $subtarefa->status == 'em_andamento' ? 'selected' : '' }}>Em Andamento</option>
                <option value="concluida" {{ $subtarefa->status == 'concluida' ? 'selected' : '' }}>Concluída</option>
            </select>

            <label for="prioridade">Prioridade</label>
            <select id="prioridade" name="prioridade" required>
                <option value="alta" {{ $subtarefa->prioridade == 'alta' ? 'selected' : '' }}>Alta</option>
                <option value="media" {{ $subtarefa->prioridade == 'media' ? 'selected' : '' }}>Média</option>
                <option value="baixa" {{ $subtarefa->prioridade == 'baixa' ? 'selected' : '' }}>Baixa</option>
            </select>

            <label for="responsible_id">Responsável (ID do usuário)</label>
            <input type="number" id="responsible_id" name="responsible_id" required value="{{ old('responsible_id', $subtarefa->responsible_id) }}">

            <div class="buttons">
                <a href="{{ route('gerente.index', $subtarefa->tarefa_id) }}" class="btn btn-secondary">Cancelar</a>
                <button type="submit" class="btn btn-primary">Salvar</button>
            </div>
        </form>
    </div>
</body>
</html>