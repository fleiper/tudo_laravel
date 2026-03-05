<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\jogo;
// Controller responsável por gerenciar as ações relacionadas aos jogos
class JogoController extends Controller
{
    // Lista todos os registros (ex: lista de jogos)
    public function index()
    {
        $jogos = Jogo::all();
        return dd($J = $jogos);  
          // Aqui você normalmente retorna uma view com todos os jogos
        // Exemplo: return view('jogos.index');
    }

    // Mostra o formulário para criar um novo jogo
    public function create()
    {
        // Aqui você retorna a view com o formulário de cadastro
        // Exemplo: return view('jogos.create');
    }

    // Salva um novo jogo no banco de dados
    public function store(Request $request)
    {
        // Aqui você recebe os dados do formulário (via POST)
        // Valida os dados
        // Salva no banco
        // Redireciona para outra página
    }

    // Mostra um jogo específico pelo ID
    public function show(string $id)
    {
        // Busca o jogo pelo ID
        // Exemplo: $jogo = Jogo::find($id);
        // return view('jogos.show', compact('jogo'));
    }

    // Mostra o formulário para editar um jogo existente
    public function edit(string $id)
    {
        // Busca o jogo pelo ID
        // Retorna a view com os dados preenchidos
    }

    // Atualiza um jogo existente no banco
    public function update(Request $request, string $id)
    {
        // Recebe os dados editados
        // Valida
        // Atualiza o registro no banco
        // Redireciona
    }

    // Remove um jogo do banco de dados
    public function destroy(string $id)
    {
        // Deleta o registro pelo ID
        // Redireciona para a listagem
    }
}
