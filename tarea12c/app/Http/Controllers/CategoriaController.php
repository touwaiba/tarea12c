<?php

namespace App\Http\Controllers;

use App\Models\Pelicula;

class CategoriaController extends Controller
{
    public function peliculas($id)
    {
        return response()->json(
            Pelicula::where('categoria_id', $id)->with('categoria')->get()
        );
    }
}
