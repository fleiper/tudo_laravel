<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\JogoController;
//Estudo de Controller
Route::get('/', [JogoController::class, 'index']);

//passando parametros para o controller - recomendado nomear rotas controllers
Route::get('/jogo/{id}',[JogoController::class,'show']);

//Puxa o controller pre-realizado no resouce
Route::resource('jogos', JogoController::class);

//Estudo de Rotas

Route::prefix('admin')->group(function () {

    Route::get('dashboard', function () {
        return "dashboard";
    });

    Route::get('users', function () {
        return "users";
    });

    Route::get('clients', function () {
        return "clients";
    });

});


// ========================================
// TRAZER GET DE ARQUIVO DENTRO DE PASTA
// ========================================
Route::get('/index', function () {
    return view('jogos.index');
});


// ========================================
// ROTAS
// ========================================

// Permite todo tipo de acesso HTTP (NÃO RECOMENDADO em produção)
Route::any('/any', function(){
    return "Permite todo tipo de acesso HTTP (não seguro)";
});

// Permite apenas métodos específicos
Route::match(["get","post"], '/match', function(){
    return "Permite acessos específicos do HTTP";
});


// ========================================
// PASSAGEM DE PARÂMETROS
// ========================================
Route::get('/produto/{id}', function($id){
    return "O id do produto é " . $id;
});


// ========================================
// ROTA QUE ENCAMINHA PARA OUTRA ROTA
// ========================================
Route::get('/sobre', function(){
    return redirect('jogos/index');
});

// Redirecionamento direto
Route::redirect('/sobre2', '/index');


// ========================================
// NOMEANDO ROTAS
// ========================================
Route::get('/news', function(){
    return view('news');
})->name('noticias');

// Redirecionando para rota nomeada
Route::get('/novidades', function(){
    return redirect()->route('noticias');
});