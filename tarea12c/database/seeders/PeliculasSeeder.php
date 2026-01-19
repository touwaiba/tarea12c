<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Categoria;
use App\Models\Pelicula;

class PeliculasSeeder extends Seeder
{
    public function run(): void
    {
        // Crear categorías
        $accion = Categoria::create(['nombre' => 'Acción']);
        $comedia = Categoria::create(['nombre' => 'Comedia']);
        $drama = Categoria::create(['nombre' => 'Drama']);
        $terror = Categoria::create(['nombre' => 'Terror']);
        $cienciaFiccion = Categoria::create(['nombre' => 'Ciencia Ficción']);
        $animacion = Categoria::create(['nombre' => 'Animación']);

        // Películas
        $peliculas = [

            // Acción
            [
                'nombre' => 'John Wick',
                'categoria_id' => $accion->id,
                'imagen' => 'https://m.media-amazon.com/images/I/81VStYnDGrL._AC_SY679_.jpg',
                'url_imdb' => 'https://www.imdb.com/title/tt2911666/',
            ],
            [
                'nombre' => 'Mad Max: Fury Road',
                'categoria_id' => $accion->id,
                'imagen' => 'https://m.media-amazon.com/images/I/81tZB6z0nUL._AC_SY679_.jpg',
                'url_imdb' => 'https://www.imdb.com/title/tt1392190/',
            ],

            // Drama
            [
                'nombre' => 'The Dark Knight',
                'categoria_id' => $drama->id,
                'imagen' => 'https://m.media-amazon.com/images/I/71poxsKqJ2L._AC_SY679_.jpg',
                'url_imdb' => 'https://www.imdb.com/title/tt0468569/',
            ],

            // Ciencia Ficción
            [
                'nombre' => 'Interstellar',
                'categoria_id' => $cienciaFiccion->id,
                'imagen' => 'https://m.media-amazon.com/images/I/91kFYg4fX3L._AC_SY679_.jpg',
                'url_imdb' => 'https://www.imdb.com/title/tt0816692/',
            ],

            // Animación
            [
                'nombre' => 'Toy Story',
                'categoria_id' => $animacion->id,
                'imagen' => 'https://m.media-amazon.com/images/I/81NJkJvDqFL._AC_SY679_.jpg',
                'url_imdb' => 'https://www.imdb.com/title/tt0114709/',
            ],
            [
                'nombre' => 'Spirited Away',
                'categoria_id' => $animacion->id,
                'imagen' => 'https://m.media-amazon.com/images/I/81n3D4t6tOL._AC_SY679_.jpg',
                'url_imdb' => 'https://www.imdb.com/title/tt0245429/',
            ],
            [
                'nombre' => 'Coco',
                'categoria_id' => $animacion->id,
                'imagen' => 'https://m.media-amazon.com/images/I/81pJbH8zDCL._AC_SY679_.jpg',
                'url_imdb' => 'https://www.imdb.com/title/tt2380307/',
            ],
        ];

        foreach ($peliculas as $pelicula) {
            Pelicula::create($pelicula);
        }

        $this->command->info('✅ Seeder ejecutado: 6 categorías y varias películas creadas correctamente.');
    }
}
