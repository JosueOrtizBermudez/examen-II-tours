<?php

namespace App\Services;

use App\Exceptions\CuposInsuficientesException;
use App\Models\Reserva;
use App\Models\Salida;
use Illuminate\Support\Facades\DB;


class ServicioReservas
{
    /**
     * @param  array<int, array{salida_id: int, cantidad_personas: int}>  $items
     *
     * @throws CuposInsuficientesException
     */
    public function reservar(int $clienteId, array $items): Reserva
    {
       
        return DB::transaction(function () use ($clienteId, $items) {
           
            $salidas = Salida::with('tour')
                ->whereIn('id', array_column($items, 'salida_id'))
                ->orderBy('id')
                ->lockForUpdate()
                ->get()
                ->keyBy('id');

          
            foreach ($items as $item) {
                $salida = $salidas[$item['salida_id']];

                if ($salida->cupos_disponibles < $item['cantidad_personas']) {
                    throw new CuposInsuficientesException(
                        $salida->id, $item['cantidad_personas'], $salida->cupos_disponibles
                    );
                }
            }

            
            $reserva = Reserva::create([
                'cliente_id' => $clienteId,
                'fecha' => now(),
                'total' => 0,
            ]);

            $total = 0;

            foreach ($items as $item) {
                $salida = $salidas[$item['salida_id']];
                $cantidad = (int) $item['cantidad_personas'];

              
                $filas = Salida::whereKey($salida->id)
                    ->where('cupos_disponibles', '>=', $cantidad)
                    ->decrement('cupos_disponibles', $cantidad);

                if ($filas === 0) {
                    throw new CuposInsuficientesException(
                        $salida->id, $cantidad, (int) $salida->fresh()->cupos_disponibles
                    );
                }

               
                $precio = (float) $salida->tour->precio_por_persona;

                $reserva->salidas()->attach($salida->id, [
                    'cantidad_personas' => $cantidad,
                    'precio_unitario' => $precio,
                ]);

                $total += $precio * $cantidad;
            }

            
            $reserva->update(['total' => $total]);

            return $reserva->load('salidas');
        });
    }
}
