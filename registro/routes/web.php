<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\JogosController;

Route::prefix('jogos')->group(function(){

    Route::get('/', [JogosController::class,'index'])->name('jogos-index');
    Route::get('/create',[JogosController::class,'create'])->name('jogos-create');
    Route::post('/', [JogosController::class,'store'])->name('jogos-store');
});

Route::get('index',function(){
    return view('jogos.index');
});
