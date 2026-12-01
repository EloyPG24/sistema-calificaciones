<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Alumno extends Model
{
    protected $primaryKey = 'numero_control';

    public $incrementing = false;

    protected $keyType = 'string';

    protected $fillable = [
        'user_id',
        'numero_control',
        'nombre_completo',
        'carrera',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function grupos(): BelongsToMany
    {
        return $this->belongsToMany(Grupo::class, 'alumno_grupo', 'alumno_numero_control', 'grupo_id', 'numero_control', 'id');
    }

    public function asistencias(): HasMany
    {
        return $this->hasMany(Asistencia::class, 'alumno_id', 'numero_control');
    }

    public function ponderaciones(): HasMany
    {
        return $this->hasMany(Ponderacion::class, 'alumno_id', 'numero_control');
    }
}
