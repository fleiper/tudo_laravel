<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastro de Usuário</title>

    <style>
        /* RESET */
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
            font-family: Arial, sans-serif;
        }

        body {
            background: linear-gradient(135deg, #007BFF, #00c6ff);
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }

        form {
            background-color: #fff;
            padding: 35px 40px;
            border-radius: 12px;
            box-shadow: 0 8px 25px rgba(0,0,0,0.15);
            width: 100%;
            max-width: 420px;
            animation: fadeIn 0.4s ease-in-out;
        }

        h2 {
            text-align: center;
            margin-bottom: 25px;
            color: #333;
        }

        .form-group {
            margin-bottom: 18px;
        }

        label {
            display: block;
            margin-bottom: 6px;
            font-weight: bold;
            color: #555;
        }

        input {
            width: 100%;
            padding: 11px;
            border: 1px solid #ccc;
            border-radius: 6px;
            outline: none;
            transition: 0.3s;
        }

        input:focus {
            border-color: #007BFF;
            box-shadow: 0 0 0 2px rgba(0,123,255,0.15);
        }

        /* =========================
           ESTILO DOS QUADRADOS
        ========================== */

        .role-container {
            display: flex;
            gap: 15px;
            margin-top: 10px;
        }

        .role-container input[type="radio"] {
            display: none;
        }

        .role-box {
            flex: 1;
            padding: 15px;
            text-align: center;
            border: 2px solid #ccc;
            border-radius: 8px;
            cursor: pointer;
            transition: all 0.3s ease;
            font-weight: bold;
            background-color: #f9f9f9;
        }

        .role-box:hover {
            border-color: #007BFF;
            background-color: #eef5ff;
            transform: translateY(-2px);
        }

        .role-container input[type="radio"]:checked + .role-box {
            border-color: #007BFF;
            background-color: #007BFF;
            color: white;
            box-shadow: 0 4px 10px rgba(0,123,255,0.3);
        }

        /* BOTÃO */
        button {
            width: 100%;
            padding: 13px;
            background-color: #007BFF;
            border: none;
            color: #fff;
            font-size: 16px;
            font-weight: bold;
            border-radius: 6px;
            cursor: pointer;
            transition: 0.3s;
            margin-top: 10px;
        }

        button:hover {
            background-color: #0056b3;
            transform: translateY(-2px);
        }

        /* ANIMAÇÃO */
        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(10px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* RESPONSIVO */
        @media (max-width: 480px) {
            form {
                padding: 25px;
            }

            .role-container {
                flex-direction: column;
            }
        }
    </style>
</head>

<body>
    <form action="/users" method="POST">
        <h2>Cadastro de Funcionário</h2>
        @csrf

        <div class="form-group">
            <label for="name">Nome:</label>
            <input type="text" id="name" name="name" placeholder="Digite seu nome" required>
        </div>

        <div class="form-group">
            <label for="email">Email:</label>
            <input type="email" id="email" name="email" placeholder="Digite seu email" required>
        </div>

        <div class="form-group">
            <label>Função:</label>
            <div class="role-container">
                <input type="radio" id="desenvolvedor" name="role" value="desenvolvedor" required>
                <label for="desenvolvedor" class="role-box">
                    Desenvolvedor
                </label>

                <input type="radio" id="designer" name="role" value="designer" required>
                <label for="designer" class="role-box">
                    Designer
                </label>
            </div>
        </div>

        <div class="form-group">
            <label for="password">Senha:</label>
            <input type="password" id="password" name="password" placeholder="Digite sua senha" required>
        </div>

        <button type="submit">Cadastrar</button>
    </form>
</body>
</html>