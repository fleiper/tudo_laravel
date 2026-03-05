<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DevController;
use App\Http\Controllers\DesignerController;
use App\Http\Controllers\GerenteController;


Route::get('/', function () {
    return view('welcome');
});
Route::prefix('dev')->group(function () {
    Route::get('/', [DevController::class, 'index'])->name('dev.index');
    Route::get('/create', [DevController::class, 'create'])->name('dev.create');
    Route::get('/createTarefa/{id}', [DevController::class, 'createTarefa'])->name('dev.createTarefa');
    Route::post('/', [DevController::class, 'store'])->name('dev.store');
    Route::get('/createTarefa', [DevController::class, 'createTarefa'])->name('dev.createTarefa');
    Route::get('/{id}/edit', action: [DevController::class, 'edit'])->where('id', '[0-9]+')->name('dev.edit');
    Route::get('/{id}/editTarefa', action: [DevController::class, 'editTarefa'])->where('id', '[0-9]+')->name('dev.editTarefa');
    Route::post('/dev/storeSubtarefa', [DevController::class, 'storeSubtarefa'])->name('dev.storeSubtarefa');
    Route::put('/{id}', [DevController::class, 'update'])->where('id', '[0-9]+')->name('dev.update');
    Route::delete('/{id}', [DevController::class, 'destroy'])->where('id', '[0-9]+')->name('dev.destroy');
});

Route::prefix('designer')->group(function () {
    Route::get('/', [DesignerController::class, 'index'])->name('designer.index');
    Route::get('/create', [DesignerController::class, 'create'])->name('designer.create');
    Route::post('/', [DesignerController::class, 'store'])->name('designer.store');
    Route::get('/{id}/edit', [DesignerController::class, 'edit'])->where('id', '[0-9]+')->name('designer.edit');
    Route::put('/{id}', [DesignerController::class, 'update'])->where('id', '[0-9]+')->name('designer.update');
    Route::delete('/{id}', [DesignerController::class, 'destroy'])->where('id', '[0-9]+')->name('designer.destroy');
});
Route::prefix('gerente')->group(function () {
    Route::get('/', [GerenteController::class, 'index'])->name('gerente.index');
    Route::get('/tarefa/create/{projeto_id}', [GerenteController::class, 'create'])->name('gerente.create');
    Route::get('/subtask/create/{tarefa_id}', [GerenteController::class, 'createSubtask'])->name('gerente.createSubtask');
    Route::post('/', [GerenteController::class, 'store'])->name('gerente.store');
    Route::post('/tarefa', [GerenteController::class, 'storeTask'])->name('gerente.storeTask');
    Route::get('/{id}/edit', [GerenteController::class, 'edit'])->where('id', '[0-9]+')->name('gerente.edit');
    Route::get('/tarefa/{id}/edit', [GerenteController::class, 'editTask'])->where('id', '[0-9]+')->name('gerente.editTask');
    Route::get('/subtarefa/{id}/edit', [GerenteController::class, 'editSubtask'])->where('id', '[0-9]+')->name('gerente.editSubtask');
    Route::put('/{id}', [GerenteController::class, 'update'])->where('id', '[0-9]+')->name('gerente.update');
    Route::put('/tarefa/{id}', [GerenteController::class, 'updateTask'])->where('id', '[0-9]+')->name('gerente.updateTask');
    Route::put('/subtarefa/{id}', [GerenteController::class, 'updateSubtask'])->where('id', '[0-9]+')->name('gerente.updateSubtask');
    Route::delete('/{id}', [GerenteController::class, 'destroy'])->where('id', '[0-9]+')->name('gerente.destroy');
    Route::delete('/tarefa/{id}', [GerenteController::class, 'destroyTask'])->where('id', '[0-9]+')->name('gerente.destroyTask');
    Route::delete('/subtarefa/{id}', [GerenteController::class, 'destroySubtask'])->where('id', '[0-9]+')->name('gerente.destroySubtask');
    Route::get('/config/{id}', [GerenteController::class, 'config'])->name('gerente.config');
});
