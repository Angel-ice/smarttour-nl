<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LogroUsuario extends Model
{
    protected $table = 'logro_usuario';
    
    protected $fillable = [
        'user_id', 'logro_id', 'fecha_obtencion'
    ];

    // Relación: Un logro_usuario pertenece a un usuario
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Relación: Un logro_usuario pertenece a un logro
    public function logro()
    {
        return $this->belongsTo(Logro::class);
    }
}
