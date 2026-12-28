<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Recompensa extends Model
{
    protected $table = 'recompensas';

    protected $fillable = [
        'logro_id', 'premio', 'codigo_canje'
    ];

    // Relación: Una recompensa pertenece a un logro específico
    public function logro()
    {
        return $this->belongsTo(Logro::class, 'logro_id');
    }
}