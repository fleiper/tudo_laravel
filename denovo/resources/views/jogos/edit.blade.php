@extends('layouts.app')
@section('content')
 <div class="container">
        <h1>Corrija as informações dos jogos aqui</h1>
        <hr>
    <form action="{{ route('jogos-update',['id'=>$jogos->id])}}" method="POST">
        @csrf
        @method('PUT')
            <div class="form-group">
                <div class="form-group">
                    <label for="nome"></label>
                    <input type="text" value="{{ $jogos->nome }}"class="form-control" name="nome" placeholder="digite o nome do jogo">
                </div>
                   <div class="form-group">
                    <label for="descrição"></label>
                    <input type="text" value="{{ $jogos->descricao }}"class="form-control" name="descricao" placeholder="descreva o jogo">
                </div>
                   <div class="form-group">
                    <label for="imagem"></label>
                    <input type="text" value="{{ $jogos->imagem }}"class="form-control" name="imagem" placeholder="url">
                </div>
                   <div class="form-group">
                    <label for="valor"></label>
                    <input type="number" value="{{ $jogos->valor }}"class="form-control" name="valor" placeholder="preço do jogo">
                </div>
                   <div class="form-group">
                    <input type="submit" class="btn btn-primary" name="submit" value="atualizar">
                </div>
                
            </div>
        </form> 
@endsection