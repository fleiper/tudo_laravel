<div class="container"></div>
<h1>Cadastre o jogo na STEAM</h1>
<hr>
<form action="{{ route('jogos.store') }}" method="POST">
    <div class="form-group">
        <div class="form-group">
            <label for="nome">Nome</label>
            <input type="text" name="nome" placeholder="Digite o nome aqui">
            <label for="nome">Descrição</label>
            <input type="text" name="descricao" placeholder="Descreva sobre o game">
            <label for="nome">Valor</label>
            <input type="text" name="valor" placeholder="Quanto está custando">
            <input type="submit" name="submit" class="btn btn-primary">
        </div>



</form>