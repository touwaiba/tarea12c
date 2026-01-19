<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Pelicula extends Model
{
    protected $table = 'peliculas';

    protected $fillable = [
        'nombre',
        'categoria_id',
        'imagen',
        'url_imdb',
    ];

public function categoria()
{
    return $this->belongsTo(\App\Models\Categoria::class);
}

}
