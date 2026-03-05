{{-- resources/views/gerente/addSubtask.blade.php --}}
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Adicionar Subtarefa</title>
    <style>
        /* Reset e layout */
        body { font-family: Arial, sans-serif; background:#f4f6f9; padding:20px; }
        .container { max-width:500px; margin:0 auto; background:#fff; padding:25px; border-radius:8px; box-shadow:0 4px 12px rgba(0,0,0,0.08);}
        h1 { text-align:center; margin-bottom:20px; color:#333; }

        /* Feedback */
        .feedback { padding:12px 16px; margin-bottom:20px; border-radius:4px; font-weight:bold; }
        .success { background:#d4edda; color:#155724; border:1px solid #c3e6cb; }
        .error { background:#f8d7da; color:#721c24; border:1px solid #f5c6cb; }

        /* Formulário */
        form label { display:block; margin-bottom:6px; font-weight:600; color:#555; }
        form input, form select, form textarea { width:100%; padding:10px; margin-bottom:15px; border:1px solid #ccc; border-radius:5px; }
        form textarea { resize: vertical; min-height:80px; }

        /* Botões */
        button { padding:10px 20px; border:none; border-radius:5px; background:#007BFF; color:#fff; cursor:pointer; font-weight:600; }
        button:hover { background:#0056b3; }
        a { text-decoration:none; color:#fff; background:#6c757d; padding:10px 20px; border-radius:5px; display:inline-block; margin-right:10px; }
        a:hover { background:#5a6268; }
    </style>
</head>
<body>

<div class="container">
    <h1>Adicionar Subtarefa à Tarefa: {{ $tarefa->titulo }}</h1>

    {{-- Feedback de sucesso ou erro --}}
    @if(session('success'))
        <div class="feedback success">{{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="feedback error">{{ session('error') }}</div>
    @endif

    <form action="{{ route('gerente.store') }}" method="POST">
        @csrf
        <input type="hidden" name="tarefa_id" value="{{ $tarefa->id }}">

        <label for="titulo">Título</label>
        <input type="text" id="titulo" name="titulo" required placeholder="Título da subtarefa" value="{{ old('titulo') }}">

        <label for="descricao">Descrição</label>
        <textarea id="descricao" name="descricao" required placeholder="Descrição detalhada">{{ old('descricao') }}</textarea>

        <label for="prazo">Prazo</label>
        <input type="date" id="prazo" name="prazo" required value="{{ old('prazo') }}">

        <label for="status">Status</label>
        <select id="status" name="status" required>
            <option value="a_fazer" {{ old('status') == 'a_fazer' ? 'selected' : '' }}>A Fazer</option>
            <option value="em_andamento" {{ old('status') == 'em_andamento' ? 'selected' : '' }}>Em Andamento</option>
            <option value="concluida" {{ old('status') == 'concluida' ? 'selected' : '' }}>Concluída</option>
        </select>

        <label for="prioridade">Prioridade</label>
        <select id="prioridade" name="prioridade" required>
            <option value="alta" {{ old('prioridade') == 'alta' ? 'selected' : '' }}>Alta</option>
            <option value="media" {{ old('prioridade') == 'media' ? 'selected' : '' }}>Média</option>
            <option value="baixa" {{ old('prioridade') == 'baixa' ? 'selected' : '' }}>Baixa</option>
        </select>

        <label for="responsible_id">Responsável (ID do usuário)</label>
        <input type="number" id="responsible_id" name="responsible_id" required value="{{ old('responsible_id') }}" placeholder="ID do responsável">

        <div class="buttons">
            <a href="{{ route('gerente.editTask', $tarefa->id) }}">Cancelar</a>
            <button type="submit">Adicionar Subtarefa</button>
        </div>
    </form>
</div>

</body>
</html>