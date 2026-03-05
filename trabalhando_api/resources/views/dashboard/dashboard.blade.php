<!DOCTYPE html>
<html lang="pt-BR">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Dashboard</title>

<style>
body {
    margin: 0;
    font-family: Arial, sans-serif;
    background: #f4f6f9;
}

.header {
    background: #007BFF;
    color: white;
    padding: 20px;
    text-align: center;
    font-size: 22px;
}

.container {
    padding: 40px;
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
    gap: 20px;
}

.card {
    background: white;
    padding: 25px;
    border-radius: 10px;
    box-shadow: 0 5px 15px rgba(0,0,0,0.1);
    text-align: center;
}

.card h3 {
    margin-bottom: 10px;
    color: #333;
}

.card p {
    font-size: 28px;
    font-weight: bold;
    color: #007BFF;
}

.logout {
    text-align: right;
    padding: 15px 40px;
}
.logout a {
    text-decoration: none;
    color: #007BFF;
    font-weight: bold;
}
</style>
</head>

<body>

<div class="header">
    Dashboard
</div>

<div class="logout">
    <form method="POST" action="{{ route('logout') }}">
        @csrf
        <button type="submit">Sair</button>
    </form>
</div>

<div class="container">
    <div class="card">
        <h3>Total de Projetos</h3>
        <p>{{ $totalProjetos }}</p>
    </div>

    <div class="card">
        <h3>Total de Tarefas</h3>
        <p>{{ $totalTarefas }}</p>
    </div>

    <div class="card">
        <h3>Tarefas Concluídas</h3>
        <p>{{ $tarefasConcluidas }}</p>
    </div>
</div>

</body>
</html>