<?php

use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CategoriaController;
use App\Http\Controllers\AutorController;
use App\Http\Controllers\LibroController;
use App\Http\Controllers\PrestamoController;



Route::apiResource('usuarios', UserController::class);

// Categorias
Route::apiResource('categorias', CategoriaController::class);

// Autores
Route::apiResource('autores', AutorController::class);

// Libros
Route::apiResource('libros', LibroController::class);

// Prestamos
Route::apiResource('prestamos', PrestamoController::class);

