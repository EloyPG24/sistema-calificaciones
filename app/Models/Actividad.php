<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Actividad extends Model
{
    protected $table = 'actividades';

    protected $fillable = [
        'tema_id',
        'nombre',
        'tipo_actividad',
        'valor_maximo',
    ];

    protected $casts = [
        'valor_maximo' => 'decimal:2',
    ];

    public function tema(): BelongsTo
    {
        return $this->belongsTo(Tema::class);
    }

    public function ponderaciones(): HasMany
    {
        return $this->hasMany(Ponderacion::class);
    }
}
