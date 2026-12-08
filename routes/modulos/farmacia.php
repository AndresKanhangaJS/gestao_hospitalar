<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\FarmaciaDispensacaoController;

Route::prefix('farmacia')->group(function () {
    Route::get('/dispensacoes', [FarmaciaDispensacaoController::class, 'index'])->middleware('permission:farmacia_dispensacoes.listar')->name('farmacia_dispensacoes.index');
    Route::get('/dispensacoes/registar', [FarmaciaDispensacaoController::class, 'create'])->middleware('permission:farmacia_dispensacoes.registar')->name('farmacia_dispensacoes.create');
    Route::post('/dispensacoes', [FarmaciaDispensacaoController::class, 'store'])->middleware('permission:farmacia_dispensacoes.registar')->name('farmacia_dispensacoes.store');

    Route::get('/dispensacoes/{dispensacao}/editar', [FarmaciaDispensacaoController::class, 'edit'])->middleware('permission:farmacia_dispensacoes.registar')->name('farmacia_dispensacoes.edit');
    Route::put('/dispensacoes/{dispensacao}', [FarmaciaDispensacaoController::class, 'update'])->middleware('permission:farmacia_dispensacoes.registar')->name('farmacia_dispensacoes.update');
    Route::get('/dispensacoes/{dispensacao}', [FarmaciaDispensacaoController::class, 'show'])->middleware('permission:farmacia_dispensacoes.listar')->name('farmacia_dispensacoes.show');
});
