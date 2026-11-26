<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['cliente_id', 'fecha', 'total'])]
class Reserva extends Model
{
    protected $table = 'reservas';

    protected function casts(): array
    {
        return [
            'fecha' => 'datetime',
            'total' => 'decimal:2',
        ];
    }

   
    public function cliente(): BelongsTo
    {
        return $this->belongsTo(Cliente::class);
    }

    
    public function salidas(): BelongsToMany
    {
        return $this->belongsToMany(Salida::class, 'items_reserva')
            ->using(ItemReserva::class)
            ->withPivot('id', 'cantidad_personas', 'precio_unitario')
            ->withTimestamps();
    }

    
    public function items(): HasMany
    {
        return $this->hasMany(ItemReserva::class);
    }
}
