<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Asistencia extends Model
{
    protected $table = 'asistencia_detalles';

    protected $fillable = [
        'clase_id',
        'alumno_id',
        'asistio',
    ];

    protected $casts = [
        'asistio' => 'boolean',
    ];

    public function clase(): BelongsTo
    {
        return $this->belongsTo(Clase::class);
    }

    public function alumno(): BelongsTo
    {
        return $this->belongsTo(Alumno::class, 'alumno_id', 'numero_control');
    }
}
