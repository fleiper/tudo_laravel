<?php


use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProjetoController;
use App\Http\Controllers\TarefaController;
use App\Http\Controllers\SubtarefaController;

Route::apiResource('projetos', ProjetoController::class);
Route::apiResource('tarefas', TarefaController::class);
Route::apiResource('subtarefas', SubtarefaController::class);