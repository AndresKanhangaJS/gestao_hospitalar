<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ACL\RoleController;
use App\Http\Controllers\ACL\PermissionController;

// PAPEIS
Route::prefix('papeis')->group(function () {
    Route::get('/', [RoleController::class, 'index'])->middleware('permission:papeis.listar')->name('roles.index');
    Route::post('/', [RoleController::class, 'store'])->middleware('permission:papeis.registar')->name('roles.store');
    Route::get('/{role}', [RoleController::class, 'edit'])->middleware('permission:papeis.editar')->name('roles.edit');
    Route::put('/{role}', [RoleController::class, 'update'])->middleware('permission:papeis.associar_permissoes')->name('roles.update');
    Route::delete('/{role}', [RoleController::class, 'destroy'])->middleware('permission:papeis.eliminar')->name('roles.destroy');
});

// PERMISSOES
Route::prefix('permissoes')->group(function () {
    Route::get('/', [PermissionController::class, 'index'])->middleware('permission:permissoes.listar')->name('permissions.index');
    Route::post('/', [PermissionController::class, 'store'])->middleware('permission:permissoes.registar')->name('permissions.store');
    Route::get('/{permission}', [PermissionController::class, 'edit'])->middleware('permission:permissoes.editar')->name('permissions.edit');
    Route::put('/{permission}', [PermissionController::class, 'update'])->middleware('permission:permissoes.editar')->name('permissions.update');
    Route::delete('/{permission}', [PermissionController::class, 'destroy'])->middleware('permission:permissoes.eliminar')->name('permissions.destroy');
});

