<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PeliculaController;
use App\Http\Controllers\CategoriaController;

// Vista principal
Route::get('/', [PeliculaController::class, 'portada']);

// Endpoints JSON (API)
Route::prefix('api')->group(function () {
    Route::get('/peliculas', [PeliculaController::class, 'list']);
    Route::get('/categorias/{id}/peliculas', [CategoriaController::class, 'peliculas']);
});
