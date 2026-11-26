<?php

namespace App\Exceptions;

use Illuminate\Http\JsonResponse;
use RuntimeException;

class CuposInsuficientesException extends RuntimeException
{
    public function __construct(
        public readonly int $salidaId,
        public readonly int $solicitados,
        public readonly int $disponibles,
    ) {
        parent::__construct(
            "La salida {$salidaId} no tiene cupos suficientes: solicitados {$solicitados}, disponibles {$disponibles}."
        );
    }

    
    public function render(): JsonResponse
    {
        return response()->json([
            'message' => $this->getMessage(),
            'salida_id' => $this->salidaId,
        ], 422);
    }
}
