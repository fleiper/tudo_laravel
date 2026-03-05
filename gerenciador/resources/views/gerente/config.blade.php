{{-- resources/views/gerente/editProject.blade.php --}}
<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Configurar Projeto</title>
    <style>
        /* Reset básico */
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
            font-family: Arial, sans-serif;
        }

        body {
            background-color: #f4f6f8;
            padding: 20px;
        }

        .container {
            max-width: 600px;
            margin: 0 auto;
            background-color: #fff;
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
        }

        h1 {
            text-align: center;
            margin-bottom: 25px;
            color: #333;
        }

        .feedback {
            padding: 12px 16px;
            margin-bottom: 20px;
            border-radius: 4px;
            font-weight: bold;
        }

        .success {
            background-color: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }

        .error {
            background-color: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }

        form label {
            display: block;
            margin-bottom: 6px;
            color: #555;
            font-weight: 600;
        }

        form input[type="text"],
        form textarea {
            width: 100%;
            padding: 10px 12px;
            margin-bottom: 18px;
            border: 1px solid #ccc;
            border-radius: 5px;
            font-size: 14px;
            transition: border-color 0.3s, box-shadow 0.3s;
        }

        form input:focus,
        form textarea:focus {
            border-color: #007BFF;
            box-shadow: 0 0 5px rgba(0, 123, 255, 0.3);
            outline: none;
        }

        textarea {
            resize: vertical;
            min-height: 100px;
        }

        .buttons {
            display: flex;
            justify-content: flex-end;
            gap: 10px;
            flex-wrap: wrap;
        }

        .btn {
            padding: 10px 20px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-weight: 600;
            transition: background-color 0.3s;
            text-align: center;
        }

        .btn-primary {
            background-color: #007BFF;
            color: #fff;
        }

        .btn-primary:hover {
            background-color: #0056b3;
        }

        .btn-secondary {
            background-color: #6c757d;
            color: #fff;
        }

        .btn-secondary:hover {
            background-color: #5a6268;
        }

        @media (max-width: 480px) {
            .buttons {
                flex-direction: column;
            }

            .btn {
                width: 100%;
            }
        }
    </style>
</head>

<body>
    <div class="container">
        <h1>Configurar Projeto</h1>

        {{-- Feedback --}}
        @if(session('success'))
            <div class="feedback success">{{ session('success') }}</div>
        @endif
        @if(session('error'))
            <div class="feedback error">{{ session('error') }}</div>
        @endif

        {{-- Formulário para atualizar projeto --}}
        <form action="{{ route('gerente.update', $projeto->id) }}" method="POST">
            @csrf
            @method('PUT')

            <label for="nome">Nome do Projeto</label>
            <input type="text" id="nome" name="nome" required placeholder="Nome do projeto" value="{{ old('nome', $projeto->nome) }}">

            <label for="descricao">Descrição</label>
            <textarea id="descricao" name="descricao" required placeholder="Descrição do projeto">{{ old('descricao', $projeto->descricao) }}</textarea>

            {{-- Aqui você pode adicionar outros campos de configuração do projeto, como datas, status, equipe, etc. --}}
            <label for="status">Status do Projeto</label>
            <select id="status" name="status" required>
                <option value="ativo" {{ $projeto->status == 'ativo' ? 'selected' : '' }}>Ativo</option>
                <option value="concluido" {{ $projeto->status == 'concluido' ? 'selected' : '' }}>Concluído</option>
                <option value="arquivado" {{ $projeto->status == 'arquivado' ? 'selected' : '' }}>Arquivado</option>
            </select>

            <label for="inicio">Data de Início</label>
            <input type="date" id="inicio" name="inicio" value="{{ old('inicio', $projeto->inicio) }}">

            <label for="fim">Data de Término</label>
            <input type="date" id="fim" name="fim" value="{{ old('fim', $projeto->fim) }}">

            <div class="buttons">
                <a href="{{ route('gerente.index') }}" class="btn btn-secondary">Voltar</a>
                <button type="submit" class="btn btn-primary">Salvar Alterações</button>
            </div>
        </form>
    </div>
</body>

</html>