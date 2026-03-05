<!DOCTYPE html>
<html lang="pt-br">
<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Lagos Web - Dashboard</title>

<style>

body{
font-family:Segoe UI;
background:#f1f5f9;
margin:0;
padding:40px;
}

.container{
max-width:900px;
margin:auto;
}

.card{
background:white;
padding:25px;
border-radius:10px;
box-shadow:0 10px 20px rgba(0,0,0,0.08);
margin-bottom:20px;
}

h2{
margin-top:0;
color:#1e293b;
}

input,select{

width:100%;
padding:8px;
margin-bottom:10px;
border-radius:5px;
border:1px solid #cbd5e1;

}

button{

padding:10px 15px;
background:#2563eb;
border:none;
color:white;
border-radius:5px;
cursor:pointer;

}

button:hover{
background:#1d4ed8;
}

pre{

background:#0f172a;
color:#38bdf8;
padding:15px;
border-radius:8px;
overflow:auto;

}

</style>

</head>

<body>

<div class="container">

<div class="card">

<h2>Login</h2>

<input id="username" placeholder="username">

<input id="password" type="password" placeholder="senha">

<button onclick="login()">Login</button>

<button onclick="logout()">Logout</button>

</div>


<div class="card">

<h2>Listar Tarefas</h2>

<button onclick="listar()">Buscar tarefas</button>

</div>


<div class="card">

<h2>Criar Tarefa</h2>

<input id="titulo" placeholder="titulo">

<input id="descricao" placeholder="descricao">

<input id="prazo" type="date">

<select id="equipe">

<option value="design">design</option>
<option value="desenvolvimento">desenvolvimento</option>

</select>

<select id="prioridade">

<option value="alta">alta</option>
<option value="media">media</option>
<option value="baixa">baixa</option>

</select>

<select id="status">

<option value="pendente">pendente</option>
<option value="andamento">andamento</option>

</select>

<input id="projeto" placeholder="projeto">

<input id="responsavel" placeholder="id do responsável">

<button onclick="criar()">Criar tarefa</button>

</div>


<div class="card">

<h2>Resposta da API</h2>

<pre id="response"></pre>

</div>

</div>


<script>

const api = "http://localhost/api";


function show(data){

document.getElementById("response").textContent =
JSON.stringify(data,null,2)

}



function token(){

return localStorage.getItem("token")

}



async function login(){

const data = {

username:document.getElementById("username").value,
password:document.getElementById("password").value

}

const response = await fetch(api+"/auth/login",{

method:"POST",

headers:{
"Content-Type":"application/json"
},

body:JSON.stringify(data)

})

const result = await response.json()

if(result.token){

localStorage.setItem("token",result.token)

alert("Login OK")

}

show(result)

}



async function logout(){

const response = await fetch(api+"/logout",{

headers:{
"Authorization":"Bearer "+token()
}

})

const result = await response.json()

localStorage.removeItem("token")

show(result)

}



async function listar(){

const response = await fetch(api+"/list_acesso",{

headers:{
"Authorization":"Bearer "+token()
}

})

const result = await response.json()

show(result)

}



async function criar(){

const data = {

titulo:document.getElementById("titulo").value,
descricao:document.getElementById("descricao").value,
prazo:document.getElementById("prazo").value,
equipe:document.getElementById("equipe").value,
prioridade:document.getElementById("prioridade").value,
status:document.getElementById("status").value,
projeto:document.getElementById("projeto").value,
responsavel:document.getElementById("responsavel").value

}

const response = await fetch(api+"/create_acesso",{

method:"POST",

headers:{
"Content-Type":"application/json",
"Authorization":"Bearer "+token()
},

body:JSON.stringify(data)

})

const result = await response.json()

show(result)

}

</script>

</body>
</html>