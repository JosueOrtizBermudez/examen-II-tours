<?php

namespace Database\Factories;

use App\Models\Tour;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Tour>
 */
class TourFactory extends Factory
{
    public function definition(): array
    {
        return [
            'nombre' => fake()->randomElement(['Cataratas', 'Canopy', 'Aguas termales', 'Cabalgata']),
            'precio_por_persona' => fake()->randomElement([15000, 25000, 40000]),
            'duracion_horas' => fake()->numberBetween(2, 8),
        ];
    }
}
