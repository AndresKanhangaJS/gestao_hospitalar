<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\FaturacaoClienteController;
use App\Http\Controllers\FaturacaoFaturaController;
use App\Http\Controllers\FaturacaoPagamentoController;

Route::prefix('faturacao')->group(function () {
    Route::get('/clientes', [FaturacaoClienteController::class, 'index'])->middleware('permission:faturacao_clientes.listar')->name('faturacao_clientes.index');
    Route::get('/clientes/registar', [FaturacaoClienteController::class, 'create'])->middleware('permission:faturacao_clientes.registar')->name('faturacao_clientes.create');
    Route::post('/clientes', [FaturacaoClienteController::class, 'store'])->middleware('permission:faturacao_clientes.registar')->name('faturacao_clientes.store');

    Route::get('/clientes/{cliente}/editar', [FaturacaoClienteController::class, 'edit'])->middleware('permission:faturacao_clientes.editar')->name('faturacao_clientes.edit');
    Route::put('/clientes/{cliente}', [FaturacaoClienteController::class, 'update'])->middleware('permission:faturacao_clientes.editar')->name('faturacao_clientes.update');
    Route::delete('/clientes/{cliente}', [FaturacaoClienteController::class, 'destroy'])->middleware('permission:faturacao_clientes.eliminar')->name('faturacao_clientes.destroy');

    Route::get('/faturas', [FaturacaoFaturaController::class, 'index'])->middleware('permission:faturacao_faturas.listar')->name('faturacao_faturas.index');
    Route::get('/faturas/registar', [FaturacaoFaturaController::class, 'create'])->middleware('permission:faturacao_faturas.registar')->name('faturacao_faturas.create');
    Route::post('/faturas', [FaturacaoFaturaController::class, 'store'])->middleware('permission:faturacao_faturas.registar')->name('faturacao_faturas.store');

    Route::get('/faturas/{fatura}/editar', [FaturacaoFaturaController::class, 'edit'])->middleware('permission:faturacao_faturas.editar')->name('faturacao_faturas.edit');
    Route::put('/faturas/{fatura}', [FaturacaoFaturaController::class, 'update'])->middleware('permission:faturacao_faturas.editar')->name('faturacao_faturas.update');
    Route::get('/faturas/{fatura}', [FaturacaoFaturaController::class, 'show'])->middleware('permission:faturacao_faturas.detalhes')->name('faturacao_faturas.show');

    Route::delete('/faturas/{fatura}', [FaturacaoFaturaController::class, 'destroy'])->middleware('permission:faturacao_faturas.eliminar')->name('faturacao_faturas.destroy');
    Route::post('/faturas/{fatura}/pagamentos', [FaturacaoPagamentoController::class, 'store'])->middleware('permission:faturacao_pagamentos.registar')->name('faturacao_pagamentos.store');

    Route::get('/faturas/{fatura}/imprimir', [FaturacaoFaturaController::class, 'imprimir'])->middleware('permission:faturacao_faturas.detalhes')->name('faturacao_faturas.imprimir');
    Route::get('/pagamentos/{pagamento}/imprimir', [FaturacaoPagamentoController::class, 'imprimir'])->middleware('permission:faturacao_faturas.detalhes')->name('faturacao_pagamentos.imprimir');
});
