<?php

use App\Http\Controllers\Api\ChaveController;
use App\Http\Controllers\Api\EmprestimoController;
use App\Http\Controllers\Api\FuncionarioController;
use App\Http\Controllers\Api\UsuarioController;
use App\Http\Controllers\Api\SystemTableController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;

Route::post('/login', [AuthController::class, 'apiLogin']);

Route::middleware('auth:sanctum')->name('api.')->group(function (): void {
Route::get('/user', fn () => request()->user()); 
Route::get('/tabelas', [SystemTableController::class, 'tables'])->name('tabelas');
Route::get('/tabelas/{table}', [SystemTableController::class, 'index'])->name('tabelas.index');
Route::post('/tabelas/{table}', [SystemTableController::class, 'store'])->name('tabelas.store');
Route::get('/tabelas/{table}/{key}', [SystemTableController::class, 'show'])->name('tabelas.show');
Route::match(['put', 'patch'], '/tabelas/{table}/{key}', [SystemTableController::class, 'update'])->name('tabelas.update');
Route::delete('/tabelas/{table}/{key}', [SystemTableController::class, 'destroy'])->name('tabelas.destroy');
Route::apiResource('usuarios', UsuarioController::class);
Route::apiResource('funcionarios', FuncionarioController::class);
Route::apiResource('chaves', ChaveController::class)->parameters(['chaves' => 'chave']);
Route::apiResource('emprestimos', EmprestimoController::class);
});

  
 