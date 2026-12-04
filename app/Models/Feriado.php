<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Feriado extends Model
{
    protected $fillable = [
        'nombre',
        'fecha',
    ];

    protected function casts(): array
    {
        return [
            'fecha' => 'date',
        ];
    }

    public function horarios(): BelongsToMany
    {
        return $this->belongsToMany(Horario::class);
    }

    public function feriadoHorarios(): HasMany
    {
        return $this->hasMany(FeriadoHorario::class, 'feriado_id');
    }

}
