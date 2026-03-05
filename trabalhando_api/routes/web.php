<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DesignController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\DevController;
use App\Http\Controllers\GerenteController;
use App\Http\Controllers\DashBoardController;


Route::get('/', function () {
    return view('welcome');
});


Route::prefix('pages')->group(function () {
    Route::get('/', [PageController::class, 'index'])->name("index");
    Route::get('/login', [PageController::class, 'show'])->name('login');
});

Route::prefix('design')->group(function () {
    Route::get('/', [DesignController::class, "index"])->name('design-index');

    Route::get('/create', [DesignController::class, 'create'])->name('design-create');

    Route::post('/', [DesignController::class, 'store'])->name('design-store');
});


Route::prefix('desenvolvimento')->group(function () {
    Route::get('', action: [DevController::class, 'index'])->name('dev-index');
});

Route::prefix('gerente')->group(function () {
    Route::get('', action: [GerenteController::class, 'index'])->name('gerente-index');
    Route::get('/create', [GerenteController::class, 'create'])->name('gerente-create');
    Route::post('/', [GerenteController::class, 'store'])->name('gerente-store');
    Route::get('/{id}/edit', [GerenteController::class, 'edit'])->where('id', '[0-9]+')->name('gerente-edit');
    Route::put('/{id}', [GerenteController::class, 'update'])->where('id', '[0-9]+')->name('gerente-update');
    Route::delete('/{id}', [GerenteController::class, 'destroy'])->where('id', '[0-9]+')->name('gerente-destroy');
});
