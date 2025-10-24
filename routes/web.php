<?php

use Illuminate\Support\Facades\Route; // ESSENCIAL
use App\Http\Controllers\ClienteController;
use App\Http\Controllers\ProdutoController;

// Página inicial mostrando os clientes
Route::get('/', [ClienteController::class, 'index']);

// CRUD de Clientes
Route::resource('clientes', ClienteController::class);

// CRUD de Produtos
Route::resource('produtos', ProdutoController::class);
