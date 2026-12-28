<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Comentario extends Model
{
    protected $table = 'comentarios';

    protected $fillable = [
        'user_id', 'sitio_id', 'fecha_visita'
    ];

    // Para que Laravel trate este campo como una fecha (Carbon)
    protected $casts = [
        'fecha_visita' => 'datetime',
    ];

    // Relación: Un comentario pertenece a un usuario
    public function usuario()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    // Relación: Un comentario pertenece a un sitio turístico
    public function sitio()
    {
        return $this->belongsTo(SitioTuristico::class, 'sitio_id');
    }
}
