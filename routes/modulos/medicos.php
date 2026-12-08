<?php

use App\Http\Controllers\MedicoController;

// Médicos
Route::prefix('profissionais')->group(function () {
    Route::get('/', [MedicoController::class, 'index'])->middleware('permission:medicos.listar')->name('medicos.index');
    Route::get('/registar', [MedicoController::class, 'create'])->middleware('permission:medicos.registar')->name('medicos.create');
    Route::post('/store', [MedicoController::class, 'store'])->middleware('permission:medicos.registar')->name('medicos.store');
    Route::get('/{medico}/editar', [MedicoController::class, 'edit'])->middleware('permission:medicos.editar')->name('medicos.edit');
    Route::get('/{medico}/detalhes', [MedicoController::class, 'show'])->middleware('permission:medicos.detalhes')->name('medicos.show');
    Route::put('/{medico}/actualizar', [MedicoController::class, 'update'])->middleware('permission:medicos.editar')->name('medicos.update');
    Route::delete('/{medico}', [MedicoController::class, 'destroy'])->middleware('permission:medicos.eliminar')->name('medicos.destroy');
});

// Receitas Médicas
Route::prefix('receitas')->group(function () {
    Route::post('/store', [MedicoController::class, 'storeReceita'])->middleware('permission:pacientes.informacoes_medicas')->name('receitas.store');
    Route::get('/{id}/imprimir', [MedicoController::class, 'imprimirReceita'])->middleware('permission:pacientes.informacoes_medicas')->name('receitas.imprimir');
});

// Documentos Médicos
Route::prefix('documentos')->group(function () {
    Route::post('/store', [MedicoController::class, 'storeDocumento'])->middleware('permission:pacientes.informacoes_medicas')->name('documentos.store');
    Route::get('/{id}/imprimir', [MedicoController::class, 'imprimirDocumento'])->middleware('permission:pacientes.informacoes_medicas')->name('documentos.imprimir');
});
