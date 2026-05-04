<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DepartamentoController;
use App\Http\Controllers\FuncionarioController;

Route::get('/', function () {return view('welcome');});

Route::get('/departamentos', [DepartamentoController::class, 'listar'])->name('departamentos.listar');

Route::get('/departamentos/create', [DepartamentoController::class, 'create'])->name('departamentos.create');

Route::post('/departamentos', [DepartamentoController::class, 'store'])->name('departamentos.store');

Route::get('/departamentos/{id}/edit', [DepartamentoController::class, 'edit'])->name('departamentos.edit');

Route::put('/departamentos/{id}', [DepartamentoController::class, 'update'])->name('departamentos.update');

Route::delete('/departamentos/{id}', [DepartamentoController::class, 'deletar'])->name('departamentos.deletar');

Route::get('/funcionarios', [FuncionarioController::class, 'listar'])->name('funcionarios.listar');

Route::get('/funcionarios/create', [FuncionarioController::class, 'create'])->name('funcionarios.create');

Route::post('/funcionarios', [FuncionarioController::class, 'store'])->name('funcionarios.store');

Route::get('/funcionarios/{id}/edit', [FuncionarioController::class, 'edit'])->name('funcionarios.edit');

Route::put('/funcionarios/{id}', [FuncionarioController::class, 'update'])->name('funcionarios.update');

Route::delete('/funcionarios/{id}', [FuncionarioController::class, 'deletar'])->name('funcionarios.deletar');