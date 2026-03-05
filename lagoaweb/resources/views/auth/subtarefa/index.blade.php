<h1>Projetos</h1>

<a href="/projetos/create">Novo Projeto</a>

<ul>
@foreach($projetos as $projeto)

<li>
    {{ $projeto->nome }}

    <a href="/projetos/{{ $projeto->id }}/edit">Editar</a>

    <form action="/projetos/{{ $projeto->id }}" method="POST">
        @csrf
        @method('DELETE')

        <button>Deletar</button>
    </form>

</li>

@endforeach
</ul>