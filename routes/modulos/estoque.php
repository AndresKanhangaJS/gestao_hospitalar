<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\EstoqueProdutoController;
use App\Http\Controllers\EstoqueLoteController;

Route::prefix('estoque')->group(function () {
    // Produtos
    Route::get('/produtos', [EstoqueProdutoController::class, 'index'])->middleware('permission:estoque_produtos.listar')->name('estoque_produtos.index');
    Route::get('/produtos/registar', [EstoqueProdutoController::class, 'create'])->middleware('permission:estoque_produtos.registar')->name('estoque_produtos.create');
    Route::post('/produtos', [EstoqueProdutoController::class, 'store'])->middleware('permission:estoque_produtos.registar')->name('estoque_produtos.store');
    Route::get('/produtos/{produto}/editar', [EstoqueProdutoController::class, 'edit'])->middleware('permission:estoque_produtos.editar')->name('estoque_produtos.edit');
    Route::put('/produtos/{produto}', [EstoqueProdutoController::class, 'update'])->middleware('permission:estoque_produtos.editar')->name('estoque_produtos.update');
    Route::delete('/produtos/{produto}', [EstoqueProdutoController::class, 'destroy'])->middleware('permission:estoque_produtos.eliminar')->name('estoque_produtos.destroy');

    // Lotes
    Route::get('/produtos/{produto}/lotes', [EstoqueLoteController::class, 'index'])->middleware('permission:estoque_produtos.listar')->name('estoque_lotes.index');
    Route::get('/produtos/{produto}/lotes/registar', [EstoqueLoteController::class, 'create'])->middleware('permission:estoque_produtos.registar')->name('estoque_lotes.create');
    Route::post('/produtos/{produto}/lotes', [EstoqueLoteController::class, 'store'])->middleware('permission:estoque_produtos.registar')->name('estoque_lotes.store');
    Route::get('/lotes/{lote}', [EstoqueLoteController::class, 'show'])->middleware('permission:estoque_produtos.listar')->name('estoque_lotes.show');
    Route::get('/lotes/{lote}/editar', [EstoqueLoteController::class, 'edit'])->middleware('permission:estoque_produtos.editar')->name('estoque_lotes.edit');
    Route::put('/lotes/{lote}', [EstoqueLoteController::class, 'update'])->middleware('permission:estoque_produtos.editar')->name('estoque_lotes.update');
    Route::delete('/lotes/{lote}', [EstoqueLoteController::class, 'destroy'])->middleware('permission:estoque_produtos.eliminar')->name('estoque_lotes.destroy');
});
