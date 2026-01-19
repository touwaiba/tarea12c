<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PeliculaController;
use App\Http\Controllers\CategoriaController;

Route::get('/', [PeliculaController::class, 'portada'])->name('portada');

Route::prefix('api')->group(function () {

    Route::get('/peliculas', [PeliculaController::class, 'list'])->name('api.peliculas.list');

});
