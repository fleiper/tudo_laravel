<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
//INTEGRA O MODEL JOGOS NO CÓDIGO
use App\Models\jogo;

//COMO SEGUNDO CONTROLLER FUNCIONAL PRECISAR SE EXTENDER DO CONTROLLER ORIGINAL, ADQUIRINDO SEUS MÉTODOS E PROPRIEDADES
class JogoController extends Controller
{
    //FUNCIONA INDEX
    public function index()
    {
        //Jogo é referente a model existente | all() recupera todos os registros dessa tabela e retorna uma coleção (lista) de objetos| $jogos tornou-se a varíavel onde é inseridos esses dados
        $jogos =  Jogo::all(); 

        //retorna a view(páginas) chamada index dentro de um pasta de paginas chamada jogo, 
        return view('jogos.index', ['jogos' => $jogos]);
        // dd(vars: $jogos); | mostraria o contéudo salvo na varíavel $jogos (que está sendo enviada ao banco de dados). 
       
    }
    
        public function create()
    {
        //retorna a página de cadastrar (Criar)
        return view('jogos.create');
    }

    public function store(Request $request)
    {
        //Jogo refere model com as informações do banco, create é um metodo elouquente criando uma informação na tabela, request está com todas as informações do formulario, e o all trás todos os campos com informações
        Jogo::create(attributes: $request->all());
        return redirect()->route('jogos-index');
        //request é uma caixa de dados do próprio php que foi guardado por conta da requisição POST no formulario
    }


    public function show(string $id) {}

    public function edit($id)
    {
        // where serve para comparar se o id da coluna é igual ao do variavel do banco, trazendo somente em com o first
        $jogos = Jogo::where('id', $id)->first();
        if (!empty($jogos)) {
            return view('jogos.edit', ['jogos'=>$jogos]);
        } else {
            return redirect()->route('jogos-index');
        }
    }


    public function update(Request $request, string $id) {
        $data=[
            'nome' =>$request ->nome,
            'descricao' =>$request ->descricao,
            'imagem' =>$request ->imagem,
            'valor' =>$request->valor,
        ];
        Jogo::where('id',$id)->update($data);
        return redirect()->route('jogos-index');
    }


    public function destroy($id) {
        Jogo::where('id', $id)->delete();
        return redirect()->route('jogos-index');
    }
}
