@extends('layouts.app')
@section('content')

    <div class="container">
        <h1>Insira um jogos a tabela de compras da steam</h1>
        <hr>
    <form action="{{ route('jogos-store') }}" method="POST">
        @csrf
            <div class="form-group">
                <div class="form-group">
                    <label for="nome"></label>
                    <input type="text" class="form-control" name="nome" placeholder="digite o nome do jogo">
                </div>
                   <div class="form-group">
                    <label for="descrição"></label>
                    <input type="text" class="form-control" name="descricao" placeholder="descreva o jogo">
                </div>
                   <div class="form-group">
                    <label for="imagem"></label>
                    <input type="text" class="form-control" name="imagem" placeholder="url">
                </div>
                   <div class="form-group">
                    <label for="valor"></label>
                    <input type="number" class="form-control" name="valor" placeholder="preço do jogo">
                </div>
                   <div class="form-group">
                    <input type="submit" class="btn btn-primary" name="submit">
                </div>
                
            </div>
        </form> 
    </div>
@endsection