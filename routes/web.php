<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\UserController;

// Route::get('/', function () {
//     return view('welcome');
// });

Route::get('/login', [AuthController::class, 'loginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:10,1');

// Route::middleware('guest')->group(function () {
//     Route::get('/login', [AuthController::class, 'loginForm'])->name('login');
//     Route::post('/login', [AuthController::class, 'login'])->name('login.submit');
// });

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    Route::get('/alterar-senha-obrigatoria', [UserController::class, 'showChangePasswordForm'])->name('password.force_change');
    Route::post('/alterar-senha-obrigatoria', [UserController::class, 'forceUpdatePassword'])->name('password.force_update');

    Route::middleware(['must.change.password'])->group(function () {
        // Dashboard
        Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

        // ACL Users
        require __DIR__.'/config_sistema/usuarios.php';

        // ACL Routes
        require __DIR__.'/config_sistema/acl.php';

        // Configurações do Sistema
        require __DIR__.'/config_sistema/parametrizacao.php';

        // Módulos do Sistema
        require __DIR__.'/modulos/pacientes.php';
        require __DIR__.'/modulos/medicos.php';
        require __DIR__.'/modulos/exames.php';
        require __DIR__.'/modulos/estoque.php';
        require __DIR__.'/modulos/farmacia.php';
        require __DIR__.'/modulos/faturacao.php';
    });
});
