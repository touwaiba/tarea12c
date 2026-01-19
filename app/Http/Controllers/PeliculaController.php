<?php

namespace App\Http\Controllers;

use App\Models\Categoria;
use App\Models\Pelicula;
use Illuminate\Http\JsonResponse;
use Illuminate\View\View;

class PeliculaController extends Controller
{
    // Vista principal
    public function portada(): View
    {
        $categorias = Categoria::orderBy('nombre')->get();
        return view('peliculas.portada', ['categorias' => $categorias]);
    }

    // API: devuelve todas las películas (JSON)
    public function list(): JsonResponse
    {
        $peliculas = Pelicula::with('categoria')
            ->orderBy('nombre')
            ->get();

        return response()->json($peliculas);
    }
}
