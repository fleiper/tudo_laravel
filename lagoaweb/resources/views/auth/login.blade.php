<!DOCTYPE html>
<html lang="pt-br">
<head>
<meta charset="UTF-8">
<title>Login</title>

<style>

body{
    font-family: Arial;
    background:#1e1e2f;
    display:flex;
    justify-content:center;
    align-items:center;
    height:100vh;
}

.card{
    background:white;
    padding:40px;
    border-radius:8px;
    width:300px;
}

input{
    width:100%;
    padding:10px;
    margin-top:10px;
}

button{
    width:100%;
    padding:10px;
    margin-top:20px;
    background:#4CAF50;
    color:white;
    border:none;
}

</style>
</head>

<body>

<div class="card">

<h2>Login</h2>

<form id="loginForm">

<input
type="email"
id="email"
placeholder="Email"
required
>

<input
type="password"
id="password"
placeholder="Senha"
required
>

<button type="submit">
Entrar
</button>

</form>

<p id="msg"></p>

</div>

<script>

document.addEventListener("DOMContentLoaded", function(){

const form = document.getElementById("loginForm");

form.addEventListener("submit", async function(e){

e.preventDefault();

const email = document.getElementById("email").value;
const password = document.getElementById("password").value;

const response = await fetch("/api/auth/login",{

method:"POST",

headers:{
"Content-Type":"application/json"
},

body:JSON.stringify({
email:email,
password:password
})

});

const data = await response.json();

if(data.token){

localStorage.setItem("token", data.token);

window.location.href="/acesso";

}else{

document.getElementById("msg").innerText="Login inválido";

}

});

});

</script>

</body>
</html>