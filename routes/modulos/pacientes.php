<?php

use App\Http\Controllers\PacienteController;
use App\Http\Controllers\EpisodioController;
use App\Http\Controllers\NotaClinicaController;
use App\Http\Controllers\TipoAtendimentoController;

// Pacientes
Route::prefix('pacientes')->group(function () {
    Route::get('/', [PacienteController::class, 'index'])->middleware('permission:pacientes.listar')->name('pacientes.index');
    Route::get('/registar', [PacienteController::class, 'create'])->middleware('permission:pacientes.registar')->name('pacientes.create');
    Route::post('/store', [PacienteController::class, 'store'])->middleware('permission:pacientes.registar')->name('pacientes.store');
    Route::get('/{paciente}/editar', [PacienteController::class, 'edit'])->middleware('permission:pacientes.editar')->name('pacientes.edit');
    Route::get('/{paciente}/detalhes', [PacienteController::class, 'show'])->middleware('permission:pacientes.detalhes')->name('pacientes.show');
    Route::put('/{paciente}/actualizar', [PacienteController::class, 'update'])->middleware('permission:pacientes.editar')->name('pacientes.update');
    Route::delete('/{paciente}', [PacienteController::class, 'destroy'])->middleware('permission:pacientes.eliminar')->name('pacientes.destroy');
    route::post('/importar', [PacienteController::class, 'import'])->middleware('permission:pacientes.registar')->name('pacientes.import');
});
// Episódios (Atendimentos)
Route::prefix('episodios')->group(function () {
    Route::get('/', [EpisodioController::class, 'index'])->middleware('permission:episodios.listar')->name('episodios.index');
    Route::get('/novo/{paciente}', [EpisodioController::class, 'create'])->middleware('permission:episodios.registar')->name('episodios.create');
    Route::post('/store', [EpisodioController::class, 'store'])->middleware('permission:episodios.registar')->name('episodios.store');
    Route::put('/triagem/{episodio}', [EpisodioController::class, 'triagem'])->middleware('permission:pacientes.fazer_triagem')->name('episodios.triagem');
    Route::get('/{episodio}/detalhes', [EpisodioController::class, 'show'])->middleware('permission:episodios.detalhes')->name('episodios.show');
    Route::delete('/{episodio}/eliminar', [EpisodioController::class, 'destroy'])->middleware('permission:episodios.eliminar')->name('episodios.destroy');
    Route::put('/{episodio}/finalizar', [EpisodioController::class, 'finalizar'])->middleware('permission:episodios.accoes')->name('episodios.finalizar');
});

// Notas Clínicas (Prontuário)
Route::prefix('notas-clinicas')->group(function () {
    Route::post('/registar', [NotaClinicaController::class, 'store'])->middleware('permission:pacientes.informacoes_medicas')->name('notas_clinicas.store');
    Route::get('/{id}/historico', [NotaClinicaController::class, 'historico'])->middleware('permission:pacientes.informacoes_medicas')->name('notas_clinicas.historico');
    Route::get('/{id}/editar', [NotaClinicaController::class, 'edit'])->middleware('permission:pacientes.informacoes_medicas')->name('notas_clinicas.edit');
    Route::put('/{id}/actualizar', [NotaClinicaController::class, 'update'])->middleware('permission:pacientes.informacoes_medicas')->name('notas_clinicas.update');
});
