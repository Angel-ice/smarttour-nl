<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Logro extends Model
{
    protected $table = 'logros';

    protected $fillable = [
        'nombre', 'descripcion', 'objetivo_visitas','xp','monedas'
    ];

    // Relación: Un logro es obtenido por muchos usuarios
    public function usuarios()
    {
        return $this->belongsToMany(User::class, 'logro_usuario')
                    ->withPivot('fecha_obtencion')
                    ->withTimestamps();
    }

    // Relación: Un logro puede tener varias recompensas asociadas
    public function recompensas()
    {
        return $this->hasMany(Recompensa::class, 'logro_id');
    }
}