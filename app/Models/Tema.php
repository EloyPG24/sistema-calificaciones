<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Tema extends Model
{
    protected $fillable = [
        'grupo_id',
        'nombre_tema',
        'porcentaje_asistencia',
        'porcentaje_actividades',
        'porcentaje_examen',
    ];

    protected $casts = [
        'porcentaje_asistencia' => 'integer',
        'porcentaje_actividades' => 'integer',
        'porcentaje_examen' => 'integer',
    ];

    public function grupo(): BelongsTo
    {
        return $this->belongsTo(Grupo::class);
    }

    public function clases(): HasMany
    {
        return $this->hasMany(Clase::class);
    }

    public function actividades(): HasMany
    {
        return $this->hasMany(Actividad::class);
    }
}
