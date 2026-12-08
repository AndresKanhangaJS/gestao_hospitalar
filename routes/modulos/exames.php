<?php

use App\Http\Controllers\ExameController;
use App\Http\Controllers\LaboratorioController;

// Exames
Route::prefix('exames')->group(function () {
    Route::post('/requisicao', [ExameController::class, 'requisicaoExameStore'])->middleware('permission:pacientes.informacoes_medicas')->name('requisicoes_exames.store');
});

Route::get('/laboratorio', [LaboratorioController::class, 'index'])->middleware('permission:laboratorio.menu')->name('laboratorio.index');
Route::get('/laboratorio/lancar/{id}', [LaboratorioController::class, 'lancarResultados'])->middleware('permission:laboratorio.menu')->name('laboratorio.lancar');
Route::post('/laboratorio/guardar', [LaboratorioController::class, 'storeResultados'])->middleware('permission:laboratorio.menu')->name('laboratorio.guardar');
Route::get('laboratorio/{id}/anexo', [LaboratorioController::class, 'baixarAnexo'])->middleware('permission:laboratorio.menu')->name('laboratorio.anexo');
Route::get('laboratorio/{id}/imprimir', [LaboratorioController::class, 'imprimirResultadosExames'])->middleware('permission:laboratorio.menu')->name('laboratorio.imprimir');

