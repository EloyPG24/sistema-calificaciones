<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Ponderacion extends Model
{
    protected $table = 'ponderacion_actividades';

    protected $fillable = [
        'actividad_id',
        'alumno_id',
        'puntos_obtenidos',
    ];

    protected $casts = [
        'puntos_obtenidos' => 'decimal:2',
    ];

    public function actividad(): BelongsTo
    {
        return $this->belongsTo(Actividad::class);
    }

    public function alumno(): BelongsTo
    {
        return $this->belongsTo(Alumno::class, 'alumno_id', 'numero_control');
    }
}
