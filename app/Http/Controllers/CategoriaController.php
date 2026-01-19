<?php

namespace App\Http\Controllers;

use App\Models\Categoria;
use Illuminate\Http\JsonResponse;

class CategoriaController extends Controller
{
    public function peliculas($id): JsonResponse
    {
        $categoria = Categoria::with('peliculas')->findOrFail($id);
        return response()->json($categoria->peliculas);

       
    }
}
