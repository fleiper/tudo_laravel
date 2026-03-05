@extends('layouts.app')
@section('content')
<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <title>Lista de Jogos</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>

    <div class="container mt-5">
        <h2 class="mb-4">
            Steam - Loja digital de games</h2>
        <h4>Faça uma nova aventura</h4>


        <div class="container">
            <a href="{{ route('jogos-create') }}"> VENHA JOGAR</a>
        </div>
        <br>
        <table class="table table-bordered table-striped">
            <thead class="table-dark">
                <tr>
                    <th>ID</th>
                    <th>Nome</th>
                    <th>Descrição</th>
                    <th>Imagem</th>
                    <th>Valor (R$)</th>
                    <th>funções</th>


                </tr>
            </thead>
            <tbody>
                @forelse($jogos as $jogo)
                <tr>
                    <td>{{ $jogo->id }}</td>
                    <td>{{ $jogo->nome }}</td>
                    <td>{{ $jogo->descricao }}</td>
                    <td>
                        @if($jogo->imagem)
                        <img src="{{ $jogo->imagem }}"
                            alt="{{ $jogo->nome }}"
                            width="150px">
                        @else
                        Sem imagem
                        @endif
                    </td>
                    <td>R$ {{ number_format($jogo->valor, 2, ',', '.') }}</td>
                    <td>
                        <!-- Botão de editar -->
                        <a href="{{ route('jogos-edit', ['id' => $jogo->id]) }}">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-pencil" viewBox="0 0 16 16">
                                <path d="M12.146.146a.5.5 0 0 1 .708 0l3 3a.5.5 0 0 1 0 .708l-10 10a.5.5 0 0 1-.168.11l-5 2a.5.5 0 0 1-.65-.65l2-5a.5.5 0 0 1 .11-.168zM11.207 2.5 13.5 4.793 14.793 3.5 12.5 1.207zm1.586 3L10.5 3.207 4 9.707V10h.5a.5.5 0 0 1 .5.5v.5h.5a.5.5 0 0 1 .5.5v.5h.293zm-9.761 5.175-.106.106-1.528 3.821 3.821-1.528.106-.106A.5.5 0 0 1 5 12.5V12h-.5a.5.5 0 0 1-.5-.5V11h-.5a.5.5 0 0 1-.468-.325" />
                            </svg>
                        </a>

                        <!-- Botão de apagar -->
                        <form action="{{ route('jogos-destroy', ['id' => $jogo->id]) }}" method="POST" style="display:inline;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" style="border:none; background:none; padding:0; cursor:pointer;">
                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-trash" viewBox="0 0 16 16">
                                    <path d="M5.5 5.5A.5.5 0 0 1 6 6v6a.5.5 0 0 1-1 0V6a.5.5 0 0 1 .5-.5m2.5 0a.5.5 0 0 1 .5.5v6a.5.5 0 0 1-1 0V6a.5.5 0 0 1 .5-.5m3 .5a.5.5 0 0 0-1 0v6a.5.5 0 0 0 1 0z" />
                                    <path d="M14.5 3a1 1 0 0 1-1 1H13v9a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V4h-.5a1 1 0 0 1-1-1V2a1 1 0 0 1 1-1H6a1 1 0 0 1 1-1h2a1 1 0 0 1 1 1h3.5a1 1 0 0 1 1 1zM4.118 4 4 4.059V13a1 1 0 0 0 1 1h6a1 1 0 0 0 1-1V4.059L11.882 4zM2.5 3h11V2h-11z" />
                                </svg>
                            </button>
                        </form>




                    </td>


                    @empty
                <tr>
                    <td colspan="5" class="text-center">Nenhum jogo cadastrado.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

</body>

</html>

@endsection