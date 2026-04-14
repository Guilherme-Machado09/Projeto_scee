<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\EquipamentoController;

// Se tentar acessar o site vazio, joga para o login
Route::get('/', function () {
    return redirect()->route('login');
});

// Rotas de Login e Logout
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Rotas do Sistema (Apenas para quem está logado)
Route::middleware('auth')->group(function () {
    
    // O CRUD de Equipamentos
    Route::get('/equipamentos', [EquipamentoController::class, 'index'])->name('equipamentos.index');
    Route::post('/equipamentos', [EquipamentoController::class, 'store'])->name('equipamentos.store');
    Route::put('/equipamentos/{id}', [EquipamentoController::class, 'update'])->name('equipamentos.update');
    Route::delete('/equipamentos/{id}', [EquipamentoController::class, 'destroy'])->name('equipamentos.destroy');
    
    // Ações de Empréstimo e Devolução (RF03)
    Route::post('/equipamentos/{id}/emprestar', [EquipamentoController::class, 'emprestar'])->name('equipamentos.emprestar');
    Route::post('/equipamentos/{id}/devolver', [EquipamentoController::class, 'devolver'])->name('equipamentos.devolver');
});