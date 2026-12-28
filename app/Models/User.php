<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use Notifiable;

    protected $fillable = [
        'name', 'email', 'password','tipo_cuenta'
    ];

    protected $hidden = [
        'password', 'remember_token',
    ];

    // Relación: Un usuario tiene muchas categorías favoritas
    public function categorias()
    {
        return $this->belongsToMany(Categoria::class, 'categoria_usuario')->withTimestamps();
    }

    // Relación: Un usuario hace muchas visitas
    public function visitas()
    {
        return $this->hasMany(Visita::class);
    }
    public function comentarios()
    {
        return $this->hasMany(Comentario::class);
    }

    // Relación: Un usuario desbloquea muchos logros
    public function logros()
    {
        return $this->belongsToMany(Logro::class, 'logro_usuario')
                    ->withPivot('fecha_obtencion')
                    ->withTimestamps();
    }
}