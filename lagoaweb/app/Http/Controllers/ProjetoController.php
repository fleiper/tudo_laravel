<?php

namespace App\Http\Controllers;

use App\Models\Projeto;
use Illuminate\Http\Request;

class ProjetoController extends Controller
{

    public function index()
    {
        $projetos = Projeto::all();

        return view('auth.projeto.index', compact('projetos'));
    }


    public function create()
    {
        return view('auth.projeto.createProjeto');
    }


    public function store(Request $request)
    {
        Projeto::create($request->all());

        return redirect('/projetos');
    }


    public function show($id)
    {
        $projeto = Projeto::findOrFail($id);

        return view('auth.projeto.show', compact('projeto'));
    }


    public function edit($id)
    {
        $projeto = Projeto::findOrFail($id);

        return view('auth.projeto.editProjeto', compact('projeto'));
    }


    public function update(Request $request, $id)
    {
        $projeto = Projeto::findOrFail($id);

        $projeto->update($request->all());

        return redirect('/projetos');
    }


    public function destroy($id)
    {
        Projeto::destroy($id);

        return redirect('/projetos');
    }

}