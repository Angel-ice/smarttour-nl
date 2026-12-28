<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Visita extends Model
{
    protected $table = 'visitas';

    protected $fillable = [
        'user_id', 'sitio_id', 'fecha_visita', 'calificacion', 'comentario','foto'
    ];

    // Para que Laravel trate este campo como una fecha (Carbon)
    protected $casts = [
        'fecha_visita' => 'datetime',
    ];

    // Relación: Una visita pertenece a un usuario
    public function usuario()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    // Relación: Una visita pertenece a un sitio turístico
    public function sitio()
    {
        return $this->belongsTo(SitioTuristico::class, 'sitio_id');
    }
}