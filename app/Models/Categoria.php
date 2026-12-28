<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Categoria extends Model
{
    protected $table = 'categorias';

    protected $fillable = ['nombre', 'descripcion','icono'];

    // Relación: Una categoría pertenece a muchos usuarios (intereses)
    public function usuarios()
    {
        return $this->belongsToMany(User::class, 'categoria_usuario')->withTimestamps();
    }

    // Relación: Una categoría tiene muchos sitios turísticos
    public function sitios()
    {
        return $this->belongsToMany(SitioTuristico::class, 'categoria_sitio', 'categoria_id', 'sitio_id')->withTimestamps();
    }
}