<form action="/tarefas/store" method="POST">
    @csrf

    <input type="text" name="nome" placeholder="Nome da tarefa">

    <button type="submit">Salvar</button>
</form>