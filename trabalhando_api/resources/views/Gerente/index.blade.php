<!DOCTYPE html>
<html lang="pt-BR">
<head>
<meta charset="UTF-8">
<title>Lista de Tarefas</title>

<style>
body {
    font-family: Arial;
    background: #f4f6f9;
    padding: 40px;
}

table {
    width: 100%;
    border-collapse: collapse;
    background: white;
    box-shadow: 0 5px 15px rgba(0,0,0,0.1);
}

th, td {
    padding: 12px;
    border: 1px solid #ddd;
    text-align: left;
}

th {
    background: #007BFF;
    color: white;
}

tr:hover {
    background: #f1f1f1;
}

.subtable {
    margin-top: 10px;
    background: #fafafa;
}
</style>
</head>

<body>

<h2>Lista de Tarefas</h2>

<table>
    <thead>
        <tr>
            <th>Título</th>
            <th>Projeto</th>
            <th>Responsável</th>
            <th>Prazo</th>
            <th>Status</th>
            <th>Prioridade</th>
        </tr>
    </thead>
    <tbody>
        @foreach($tasks as $task)
        <tr>
            <td>{{ $task->titulo }}</td>
            <td>{{ $task->project->nome ?? '—' }}</td>
            <td>{{ $task->responsible->name ?? '—' }}</td>
            <td>{{ $task->prazo }}</td>
            <td>{{ $task->status }}</td>
            <td>{{ $task->prioridade }}</td>
        </tr>

        {{-- SUBTASKS --}}
        @if($task->subtasks->count() > 0)
        <tr>
            <td colspan="6">
                <strong>Subtarefas:</strong>
                <table class="subtable">
                    <tr>
                        <th>Título</th>
                        <th>Responsável</th>
                        <th>Status</th>
                        <th>Prazo</th>
                    </tr>
                    @foreach($task->subtasks as $sub)
                    <tr>
                        <td>{{ $sub->titulo }}</td>
                        <td>{{ $sub->responsible->name ?? '—' }}</td>
                        <td>{{ $sub->status }}</td>
                        <td>{{ $sub->prazo }}</td>
                    </tr>
                    @endforeach
                </table>
            </td>
        </tr>
        @endif

        @endforeach
    </tbody>
</table>

</body>
</html>