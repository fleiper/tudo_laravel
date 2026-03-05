<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use APP\Http\Controllers\DevController;
use APP\Http\Controllers\DesignController;
use APP\Http\Controllers\GerenteController;
use App\Http\Controllers\TarefaController;
use App\Http\Controllers\SubtarefaController;
use App\Http\Controllers\ProjetoController;


Route::get('/projetos', [ProjetoController::class, 'index']);
Route::get('/tarefas', [TarefaController::class, 'index']);
Route::get('/subtarefas', [SubtarefaController::class, 'index']);

Route::get('/design', [TarefaController::class, 'index']);

Route::get('/tarefa/create', [TarefaController::class, 'create']);
Route::post('/tarefa/store', [TarefaController::class, 'store']);

Route::get('/tarefa/edit/{id}', [TarefaController::class, 'edit']);
Route::post('/tarefa/update/{id}', [TarefaController::class, 'update']);

Route::get('/tarefa/delete/{id}', [TarefaController::class, 'destroy']);


Route::get('/subtarefa/create/{tarefa}', [SubtarefaController::class, 'create']);
Route::post('/subtarefa/store', [SubtarefaController::class, 'store']);
Route::get('/subtarefa/edit/{id}', [SubtarefaController::class, 'edit']);
Route::post('/subtarefa/update/{id}', [SubtarefaController::class, 'update']);
Route::get('/subtarefa/delete/{id}', [SubtarefaController::class, 'destroy']);

// ROUTES A SE APRENDER: 
// Route::prefix('dev')->controller(DevController::class)->group(function () {
//     Route::get('/', 'index')->name('dev.index');
//     Route::get('/createTarefa', 'createTarefa')->name('dev.createTarefa');
//     Route::get('/createSubtarefa', 'createSubtarefa')->name('dev.createSubtarefa');
//     Route::post('/', 'store')->name('dev.store');

//     Route::get('/{id}/editTarefa', 'editTarefa')->name('dev.editTarefa');
//     Route::get('/{id}/editSubtarefa', 'editSubtarefa')->name('dev.editSubtarefa');

//     Route::put('/{id}', 'update')->name('dev.update');
//     Route::delete('/{id}', 'destroySubtarefa')->name('dev.deleteSubtarefa');
// });
//===================================================================================
// No segundo haveria apenas um controller. TaskController
// Route::prefix('{tipo}')->controller(TaskController::class)->group(function () {

//     Route::get('/', 'index');
    
//     Route::get('/createTarefa', 'createTarefa');
//     Route::get('/createSubtarefa', 'createSubtarefa');

//     Route::post('/', 'store');

//     Route::get('/{id}/editTarefa', 'editTarefa');
//     Route::get('/{id}/editSubtarefa', 'editSubtarefa');

//     Route::put('/{id}', 'update');

//     Route::delete('/{id}', 'destroy');
// });

// Route::prefix("dev")->group(function () {
//     Route::get('/', [DevController::class, 'index'])->name('dev.index');
//     Route::get('/createTarefa', action: [DevController::class, 'indexTarefa'])->name('dev.createTarefa');
//     Route::get('/createSubtarefa', action: [DevController::class, 'indexSubtarefa'])->name('dev.createSubtarefa');
//     Route::post('/', [DevController::class, 'store'])->name('dev-store');
//     Route::get('/{id}/editTarefa', [DevController::class, 'editTarefa'])->name(name: 'dev.editTarefa');
//     Route::get('/{id}/editSubtarefa', [DevController::class, 'editSubtarefa'])->name(name: 'dev.editSubtarefa');
//     Route::put('{id}', [DevController::class, 'update'])->name('dev.update');
//     Route::delete('/{id}', [DevController::class, 'destroySubtarefa'])->name('dev.deleteSubtarefa');
// });

// Route::prefix("design")->group(function () {
//     Route::get('/',[DesignController::class,'index'])->name('design.index');
//     Route::get('/createTarefa', [DesignController::class, 'createTarefa'])->name('design.createTarefa');
//     Route::get('/createSubtarefa', [DesignController::class,'createSubtarefa'])->name('design.createSubtarefa');
//     Route::post('/', [DesignController::class,'store'])->name('design.store');
//     Route::get('/{id}/editTarefa', [DesignController::class,'editTarefa'])->name('design.editTarefa');
//     Route::get('/{id}/editSubtarefa', [DesignController::class,'editSubtarefa'])->name('design.editSubtarefa');
//     Route::put('{id}', [DesignController::class,'design.update'])->name('design.update');
//     Route::delete('/{id}', [DesignController::class,'destroySubtarefa'])->name('design.delete');

// });

// Route::prefix("gerente")->group(function () {
//     Route::get('/', [ GerenteController::class,'index'])->name('gerente.index');
//     Route::get('/createTarefa',[GerenteController::class,'createTarefa'])->name('gerente.createTarefa');
//     Route::get('/createSubtarefa',[GerenteController::class,'createSubtarefa'])->name('gerente.createSubtarefa');
//     Route::post('/',[GerenteController::class,'store'])->name('gerente.store');
//     Route::get('/{id}/editTarefa', [GerenteController::class,'editTarefa'])->name('gerente.editTarefa');
//     Route::get('/{id}/editSubtarefa',[GerenteController::class,'editSubtarefa'])->name('gerente.editSubtarefa');
//     Route::get('{id}/editProjeto', [GerenteController::class,'editProjeto'])->name('gerente.editProjeto');
//     Route::put('/{id}', [GerenteController::class,'update'])->name('gerente.update');
//     Route::delete('/tarefa/{id}', [GerenteController::class,'destroyTarefa'])->name('gerente.destroyTarefa');
//     Route::delete('/subtarefa/{id}', [GerenteController::class,'destroySubtarefa'])->name('gerente.destroySubtarefa');


// });


// Route::get('/', function () {
//     return view('welcome');
// });
// // Rotas para exibir as páginas de signup/login
// Route::view('/signup', 'auth.signup')->name('signup');
// Route::get('/dashboard', function () {
//     return view('dashboard');
// });
// Route::view('/gerente', 'gerente.index');

// Route::view('/dev', 'dev.index');

// Route::view('/design', 'design.index');
// Route::get('/login', function () {
//     return view('auth.login');
// });
Route::get('/design', function () {
    return view('auth.design.index');
});