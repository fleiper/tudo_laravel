<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\JogoController;


//Controlle das rotas, 
//PREFIX serve para agrupar diversas rotas que seguiram uma mesma estrutra. EXEMPLO: todas são dentro da pasta jogos, logo é correto ser acessado somente as edições/exclusões e criações dos jogos
//inserido "jogos" na URL de todos com prefix
Route::prefix("jogos")->group(function () {

    //Rota get, nesse caso busca a function index de JogoController e insere um nome a ser inserido na URL
    Route::get("/", [JogoController::class, "index"])->name("jogos-index");
    //Rota get para acessar a view create, nesse caso busca a function create de JogoController e insere um nome a ser inserido na URL 
    Route::get('/create', [JogoController::class, 'create'])->name('jogos-create');
    //Recebe os dados enviados do formulário e chama a função store para salvar no banco”. e faz isso usando a function store no controller e insere um nome a ser inserido na URL
    Route::post('/', [JogoController::class, 'store'])->name('jogos-store');
    //Rota get, nesse caso busca a function edit de JogoController e insere um nome a ser inserido na URL usando where para garantir que só IDs numéricos sejam aceitos.
    Route::get('/{id}/edit', [JogoController::class, 'edit'])->where('id', '[0-9]+')->name('jogos-edit');
    //Rota para alterar dados puxando o a variavel id (variavel pois pode ir na de qualquer registro com ID, podendo ir no 2 ou 5)
    Route::put('/{id}', [JogoController::class, 'update'])->where('id', '[0-9]+')->name('jogos-update');
    //Rota para deletar dados puxando o a variavel id (variavel pois pode ir na de qualquer registro com ID, podendo ir no 2 ou 5)
    Route::delete('/{id}', [JogoController::class, 'destroy'])->where('id', '[0-9]+')->name('jogos-destroy');
});
