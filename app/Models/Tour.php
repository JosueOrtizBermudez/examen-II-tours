<?php

namespace App\Models;

use Database\Factories\TourFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['nombre', 'precio_por_persona', 'duracion_horas'])]
class Tour extends Model
{
    /** @use HasFactory<TourFactory> */
    use HasFactory;

    protected $table = 'tours';

    protected function casts(): array
    {
        return [
            'precio_por_persona' => 'decimal:2',
            'duracion_horas' => 'integer',
        ];
    }

   
    
    public function salidas(): HasMany
    {
        return $this->hasMany(Salida::class);
    }

    
    public function programarSalida(string $fecha, int $cupos, ?Guia $guia = null): Salida
    {
        return $this->salidas()->create([
            'fecha' => $fecha,
            'cupos_disponibles' => $cupos,
            'guia_id' => $guia?->id,
        ]);
    }
}
