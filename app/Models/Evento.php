<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Evento extends Model
{
    protected $table = 'eventos';

    protected $fillable = [
        'nombre', 'descripcion', 'fecha_inicio', 'fecha_fin', 'sitio_id', 'visitas'
    ];

    public function sitio()
    {
        return $this->belongsTo(SitioTuristico::class, 'sitio_id');
    }
}
