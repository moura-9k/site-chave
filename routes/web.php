<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\ChavesController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\EmprestimosController;
use App\Http\Controllers\ProfilePhotoController;
use App\Http\Controllers\UsuariosController;
use Illuminate\Support\Facades\Route;

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'create'])->name('login');
    Route::post('/login', [AuthController::class, 'store'])->middleware('throttle:6,1')->name('login.store');
    Route::get('/cadastro', [AuthController::class, 'register'])->name('register');
    Route::post('/cadastro', [AuthController::class, 'storeRegistration'])->middleware('throttle:3,1')->name('register.store');
    Route::get('/primeiro-acesso', [AuthController::class, 'setup'])->name('setup');
    Route::post('/primeiro-acesso', [AuthController::class, 'storeFirstUser'])->middleware('throttle:3,1')->name('setup.store');
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'destroy'])->name('logout');
    Route::get('/minha-foto', [ProfilePhotoController::class, 'edit'])->name('profile.photo.edit');
    Route::put('/minha-foto', [ProfilePhotoController::class, 'update'])->name('profile.photo.update');
    Route::delete('/minha-foto', [ProfilePhotoController::class, 'destroy'])->name('profile.photo.destroy');
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
    Route::resource('chaves', ChavesController::class)->parameters(['chaves' => 'chave']);
    Route::resource('usuarios', UsuariosController::class)->except(['show']);
    Route::get('/emprestimos', [EmprestimosController::class, 'index'])->name('emprestimos.index');
    Route::post('/emprestimos', [EmprestimosController::class, 'store'])->name('emprestimos.store');
    Route::patch('/emprestimos/{emprestimo}/devolver', [EmprestimosController::class, 'devolver'])->name('emprestimos.devolver');

    Route::get('/cadastro_usuario', fn () => redirect()->route('usuarios.create'))->name('cadastro_usuario');
});
