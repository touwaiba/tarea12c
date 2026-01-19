<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Categoria;
use App\Models\Pelicula;

class PeliculasSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Crear categorías
       
        $accion = Categoria::create(['nombre' => 'Acción']);
        $comedia = Categoria::create(['nombre' => 'Comedia']);
        $drama = Categoria::create(['nombre' => 'Drama']);
        $terror = Categoria::create(['nombre' => 'Terror']);
        $cienciaFiccion = Categoria::create(['nombre' => 'Ciencia Ficción']);
        $animacion = Categoria::create(['nombre' => 'Animación']);

        // Crear películas
        $peliculas = [

            // Acción
            [
                'nombre' => 'John Wick',
                'categoria_id' => $accion->id,
                'imagen' => 'https://m.media-amazon.com/images/M/MV5BMTU2NTAxODczMF5BMl5BanBnXkFtZTgwMTM2Njk2MzE@._V1_.jpg',
                'url_imdb' => 'https://www.imdb.com/title/tt2911666/',
            ],
            [
                'nombre' => 'Mad Max: Fury Road',
                'categoria_id' => $accion->id,
                'imagen' => 'https://m.media-amazon.com/images/M/MV5BMjE5Njg1ODc0NF5BMl5BanBnXkFtZTgwNTI0OTM5NDE@._V1_.jpg',
                'url_imdb' => 'https://www.imdb.com/title/tt1392190/',
            ],
            [
                'nombre' => 'The Dark Knight',
                'categoria_id' => $accion->id,
                'imagen' => 'https://m.media-amazon.com/images/M/MV5BMTMxNTMwODM0NF5BMl5BanBnXkFtZTcwODAyMTk2Mw@@._V1_.jpg',
                'url_imdb' => 'https://www.imdb.com/title/tt0468569/',
            ],

            // Comedia
            [
                'nombre' => 'The Grand Budapest Hotel',
                'categoria_id' => $comedia->id,
                'imagen' => 'https://m.media-amazon.com/images/M/MV5BMjIxMDY1NDM1Nl5BMl5BanBnXkFtZTgwNjU4MDA3MTE@._V1_.jpg',
                'url_imdb' => 'https://www.imdb.com/title/tt2278388/',
            ],

            // Terror
            [
                'nombre' => 'The Conjuring',
                'categoria_id' => $terror->id,
                'imagen' => 'https://m.media-amazon.com/images/M/MV5BMTM3NzQ3NzYwOF5BMl5BanBnXkFtZTcwODQzODkxOQ@@._V1_.jpg',
                'url_imdb' => 'https://www.imdb.com/title/tt1457767/',
            ],
            [
                'nombre' => 'Get Out',
                'categoria_id' => $terror->id,
                'imagen' => 'https://m.media-amazon.com/images/M/MV5BMjUxNjY5NjQ1NV5BMl5BanBnXkFtZTgwODU1ODg2MTI@._V1_.jpg',
                'url_imdb' => 'https://www.imdb.com/title/tt5052448/',
            ],

            // Ciencia Ficción
            [
                'nombre' => 'Inception',
                'categoria_id' => $cienciaFiccion->id,
                'imagen' => 'https://m.media-amazon.com/images/M/MV5BMjAxMzY3NjcxNF5BMl5BanBnXkFtZTcwNTI5OTM0Mw@@._V1_.jpg',
                'url_imdb' => 'https://www.imdb.com/title/tt1375666/',
            ],
            [
                'nombre' => 'The Matrix',
                'categoria_id' => $cienciaFiccion->id,
                'imagen' => 'https://m.media-amazon.com/images/M/MV5BNzQzOTk3OTAtNDQwZS00ZjQ4LWE5ZTQtNjZkZDA3NmY5Njk4XkEyXkFqcGdeQXVyNDYyMDk5MTU@._V1_.jpg',
                'url_imdb' => 'https://www.imdb.com/title/tt0133093/',
            ],
            [
                'nombre' => 'Interstellar',
                'categoria_id' => $cienciaFiccion->id,
                'imagen' => 'https://m.media-amazon.com/images/M/MV5BMjIxNTU4MzY4MF5BMl5BanBnXkFtZTgwNzUxNjM3MjE@._V1_.jpg',
                'url_imdb' => 'https://www.imdb.com/title/tt0816692/',
            ],

            // Animación
            [
                'nombre' => 'Toy Story',
                'categoria_id' => $animacion->id,
                'imagen' => 'https://m.media-amazon.com/images/M/MV5BMDU2ZWJlMjktMTRhMy00OTQwLTg0ZjEtYzY2ZTk0N2ZlODRkXkEyXkFqcGdeQXVyNDYyMDk5MTU@._V1_.jpg',
                'url_imdb' => 'https://www.imdb.com/title/tt0114709/',
            ],
            [
                'nombre' => 'Spirited Away',
                'categoria_id' => $animacion->id,
                'imagen' => 'https://m.media-amazon.com/images/M/MV5BMjZmM2ZlMDUtNDI0Zi00YzFiLWIyNTctNmI1ZDI0NzE4ZjVmXkEyXkFqcGdeQXVyMTMxODk2OTU@._V1_.jpg',
                'url_imdb' => 'https://www.imdb.com/title/tt0245429/',
            ],
            [
                'nombre' => 'Coco',
                'categoria_id' => $animacion->id,
                'imagen' => 'https://m.media-amazon.com/images/M/MV5BYjQ5NjM0Y2YtNjZkNC00ZDI4LWI3MzgtNTQ5MTk5NzYxYzNjXkEyXkFqcGdeQXVyNjY1MTg4Mzc@._V1_.jpg',
                'url_imdb' => 'https://www.imdb.com/title/tt2380307/',
            ],
        ];

        // Insertar películas
        foreach ($peliculas as $pelicula) {
            Pelicula::create($pelicula);
        }

        $this->command->info('Seeder de películas ejecutado correctamente');
    }
}
