<!DOCTYPE html>
<html>
<head>
    <title>Editar Tarefa</title>
</head>
<body>

<h1>Editar Tarefa</h1>

<form action="{{ route('designer.update', $tarefa->id) }}" method="POST">
    @csrf
    @method('PUT')

    <label>Título:</label><br>
    <input type="text" name="titulo" value="{{ $tarefa->titulo }}" required><br><br>

    <label>Descrição:</label><br>
    <textarea name="descricao">{{ $tarefa->descricao }}</textarea><br><br>

    <label>Prazo:</label><br>
    <input type="date" name="prazo" value="{{ $tarefa->prazo }}"><br><br>

    <label>Status:</label><br>
    <select name="status">
        <option value="a_fazer" {{ $tarefa->status == 'a_fazer' ? 'selected' : '' }}>Pendente</option>
        <option value="em_andamento" {{ $tarefa->status == 'em_andamento' ? 'selected' : '' }}>Em andamento</option>
        <option value="concluida" {{ $tarefa->status == 'concluida' ? 'selected' : '' }}>Concluída</option>
    </select><br><br>

    <label>Prioridade:</label><br>
    <select name="prioridade">
        <option value="baixa" {{ $tarefa->prioridade == 'baixa' ? 'selected' : '' }}>Baixa</option>
        <option value="media" {{ $tarefa->prioridade == 'media' ? 'selected' : '' }}>Média</option>
        <option value="alta" {{ $tarefa->prioridade == 'alta' ? 'selected' : '' }}>Alta</option>
    </select><br><br>

    <button type="submit">Atualizar</button>
</form>

</body>
</html>