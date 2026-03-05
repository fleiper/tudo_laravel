<!DOCTYPE html>
<html>
<head>
    <title>Criar Tarefa</title>
</head>
<body>

<h1>Nova Tarefa</h1>

<form action="{{ route('designer.store') }}" method="POST">
    @csrf

    <label>Título:</label><br>
    <input type="text" name="titulo" required><br><br>

    <label>Descrição:</label><br>
    <textarea name="descricao"></textarea><br><br>

    <label>Prazo:</label><br>
    <input type="date" name="prazo"><br><br>

    <label>Status:</label><br>
    <select name="status">
        <option value="pendente">Pendente</option>
        <option value="em_andamento">Em andamento</option>
        <option value="concluida">Concluída</option>
    </select><br><br>

    <label>Prioridade:</label><br>
    <select name="prioridade">
        <option value="baixa">Baixa</option>
        <option value="media">Média</option>
        <option value="alta">Alta</option>
    </select><br><br>

    <label>ID do Projeto:</label><br>
    <input type="number" name="projetos_id"><br><br>

    <label>ID do Responsável (Designer):</label><br>
    <input type="number" name="responsible_id"><br><br>

    <button type="submit">Salvar</button>
</form>

</body>
</html>