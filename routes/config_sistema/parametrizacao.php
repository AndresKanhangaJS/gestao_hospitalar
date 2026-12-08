<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TipoAtendimentoController;
use App\Http\Controllers\SeguradoraController;
use App\Http\Controllers\EmpresaController;
use App\Http\Controllers\ExameController;

// EMPRESAS
Route::prefix('empresas')->group(function () {
    Route::get('/', [EmpresaController::class, 'index'])->middleware('permission:gestao_empresas.menu')->name('empresas.index');
    Route::post('/registrar', [EmpresaController::class, 'store'])->middleware('permission:gestao_empresas.menu')->name('empresas.store');
    Route::post('/{id}/atualizar', [EmpresaController::class, 'update'])->middleware('permission:gestao_empresas.menu')->name('empresas.update');
});

// Tipos de Atendimentos
Route::prefix('tipos-atendimentos')->group(function () {
    Route::get('/', [TipoAtendimentoController::class, 'index'])->middleware('permission:gestao_tipos_atendimentos.menu')->name('tipos_atendimentos.index');
    Route::post('/registrar', [TipoAtendimentoController::class, 'store'])->middleware('permission:gestao_tipos_atendimentos.menu')->name('tipos_atendimentos.store');
    Route::post('/{id}/atualizar', [TipoAtendimentoController::class, 'update'])->middleware('permission:gestao_tipos_atendimentos.menu')->name('tipos_atendimentos.update');
});

// Exames
Route::prefix('exames')->group(function () {
    Route::get('/', [ExameController::class, 'index'])->middleware('permission:gestao_exames.menu')->name('exames.index');
    Route::post('/registrar', [ExameController::class, 'store'])->middleware('permission:gestao_exames.menu')->name('exames.store');
    Route::post('/{id}/atualizar', [ExameController::class, 'update'])->middleware('permission:gestao_exames.menu')->name('exames.update');

    // Rota para buscar os itens via AJAX ao abrir o modal
    Route::get('/{id}/itens', [ExameController::class, 'getItens'])->middleware('permission:gestao_exames.menu')->name('exames.itens');

    // Rotas para Categorias de Exames
    Route::prefix('categorias')->group(function () {
        Route::post('/registrar', [ExameController::class, 'storeExameCat'])->middleware('permission:gestao_exames.menu')->name('exame_categorias.store');
    });
});

// CONVÉNIOS E SEGURADORAS
Route::prefix('convenios')->group(function () {
    Route::get('/', [SeguradoraController::class, 'index'])->middleware('permission:convenios.listar')->name('seguradoras.index');
    Route::post('/registrar', [SeguradoraController::class, 'store'])->middleware('permission:convenios.registar')->name('seguradoras.store');
    Route::post('/{id}/atualizar', [SeguradoraController::class, 'update'])->middleware('permission:convenios.editar')->name('seguradoras.update');
});


// AUDITORIA (apenas leitura)
Route::get('/auditoria', [\App\Http\Controllers\AuditoriaController::class, 'index'])
    ->middleware('permission:auditoria.listar')->name('auditoria.index');
