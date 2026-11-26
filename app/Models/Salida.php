<?php

namespace App\Models;

use Database\Factories\SalidaFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['tour_id', 'guia_id', 'fecha', 'cupos_disponibles'])]
class Salida extends Model
{
    /** @use HasFactory<SalidaFactory> */
    use HasFactory;

    protected $table = 'salidas';

    protected function casts(): array
    {
        return [
            'fecha' => 'date',
            'cupos_disponibles' => 'integer',
        ];
    }

    
    public function tour(): BelongsTo
    {
        return $this->belongsTo(Tour::class);
    }

    
    public function guia(): BelongsTo
    {
        return $this->belongsTo(Guia::class);
    }

   
}
