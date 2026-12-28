<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

use App\Models\Categoria;
use App\Models\Evento;

class SitioTuristico extends Model
{
    // Forzamos el nombre de la tabla porque en español Laravel podría buscar "sitio_turisticos"
    protected $table = 'sitios_turisticos';

    protected $fillable = [
        'nombre', 'descripcion', 'direccion', 'latitud', 'longitud', 'user_id','categoria_id'
    ];

    // Relación: Un sitio turístico tiene varias categorías
    public function categoria()
    {
        return $this->belongsTo(Categoria::class, 'categoria_id');
    }
    public function eventos()
    {
        return $this->hasMany(Evento::class, 'sitio_id');
    }

    // Relación: Un sitio recibe muchas visitas
    public function visitas()
    {
        return $this->hasMany(Visita::class, 'sitio_id');
    }
    public function ultimaVisitaConFoto()
    {
        return $this->hasOne(Visita::class, 'sitio_id')
                    ->whereNotNull('foto')
                    ->latestOfMany(); // Trae la más reciente. Usa oldestOfMany() si prefieres la primera.
    }
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}