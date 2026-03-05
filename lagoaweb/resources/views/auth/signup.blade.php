<!DOCTYPE html>
<html lang="pt-br">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Signup - Lagos Web</title>
<style>
body{margin:0;font-family:sans-serif;background:#f1f5f9;}
.container{max-width:400px;margin:80px auto;padding:20px;}
.card{background:#fff;border-radius:12px;box-shadow:0 10px 25px rgba(0,0,0,0.08);padding:30px;}
.card h2{text-align:center;margin-bottom:20px;color:#1e293b;}
input,select,button{width:100%;padding:10px;margin-bottom:15px;border-radius:6px;border:1px solid #cbd5e1;font-size:14px;}
button{background:#2563eb;color:#fff;border:none;cursor:pointer;}
button:hover{background:#1d4ed8;}
.message{text-align:center;margin-bottom:15px;font-weight:bold;}
</style>
</head>
<body>
<div class="container">
    <div class="card">
        <h2>Cadastro de Usuário</h2>

        <div class="message" id="message"></div>

        <form id="signupForm">
            <input type="text" name="name" placeholder="Nome" required>
            <input type="text" name="username" placeholder="Username" required>
            <input type="email" name="email" placeholder="Email" required>

            <select name="equipe" required>
                <option value="">Selecione equipe</option>
                <option value="desenvolvimento">Desenvolvimento</option>
                <option value="design">Design</option>
            </select>

            <select name="role" required>
                <option value="">Selecione role</option>
                <option value="gerente">Gerente</option>
                <option value="desenvolvedor">Desenvolvedor</option>
                <option value="designer">Designer</option>
            </select>

            <input type="password" name="password" placeholder="Senha" required>

            <button type="submit">Cadastrar</button>
        </form>

        <a href="{{ url('/login') }}">Já possui conta? Faça login</a>
    </div>
</div>

<script>
document.getElementById('signupForm').addEventListener('submit', async function(e){
    e.preventDefault();

    const form = e.target;
    const messageDiv = document.getElementById('message');

    const data = {
        name: form.name.value.trim(),
        username: form.username.value.trim(),
        email: form.email.value.trim(),
        equipe: form.equipe.value,
        role: form.role.value,
        password: form.password.value
    };

    messageDiv.textContent = "Enviando...";
    messageDiv.style.color = "black";

    try {
        const response = await fetch("{{ url('/api/auth/signup') }}", {
            method: "POST",
            headers: {
                "Content-Type": "application/json",
                "Accept": "application/json"
            },
            body: JSON.stringify(data)
        });

        let result;

        try {
            result = await response.json();
        } catch {
            throw new Error("Resposta inválida do servidor");
        }

        if (!response.ok) {
            throw new Error(result.message || "Erro ao cadastrar");
        }

        messageDiv.style.color = "green";
        messageDiv.textContent = result.message || "Usuário cadastrado com sucesso!";

        form.reset();

    } catch (error) {
        messageDiv.style.color = "red";
        messageDiv.textContent = error.message || "Erro de conexão com o servidor";
    }
});
</script>
</body>
</html>