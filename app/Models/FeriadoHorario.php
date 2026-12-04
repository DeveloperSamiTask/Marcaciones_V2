<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class FeriadoHorario extends Model
{
    protected $table = 'feriado_horario';

    public $timestamps = false;

    protected $fillable = [
        'feriado_id',
        'horario_id',
    ];

    // Relación con Feriado
    public function feriado(): BelongsTo
    {
        return $this->belongsTo(Feriado::class, 'feriado_id');
    }

    // Relación con Horario
    public function horario(): BelongsTo
    {
        return $this->belongsTo(Horario::class, 'horario_id');
    }
}
