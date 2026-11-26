<?php

use App\Models\Cliente;
use App\Models\Reserva;
use App\Models\Salida;
use App\Models\Tour;



test('una reserva válida con dos salidas se registra y descuenta los cupos', function () {
    // Arrange
    $cliente = Cliente::factory()->create();
    $salida1 = Salida::factory()
        ->for(Tour::factory()->create(['precio_por_persona' => 25000]))
        ->create(['cupos_disponibles' => 10]);
    $salida2 = Salida::factory()
        ->for(Tour::factory()->create(['precio_por_persona' => 40000]))
        ->create(['cupos_disponibles' => 5]);

    // Act
    $respuesta = $this->postJson('/reservas', [
        'cliente_id' => $cliente->id,
        'items' => [
            ['salida_id' => $salida1->id, 'cantidad_personas' => 3],
            ['salida_id' => $salida2->id, 'cantidad_personas' => 2],
        ],
    ]);

    // Assert
    $respuesta->assertCreated();

    expect(Reserva::count())->toBe(1);
    $reserva = Reserva::first();
    expect($reserva->cliente_id)->toBe($cliente->id)
        ->and((float) $reserva->total)->toBe(155000.0); // 3×25 000 + 2×40 000

    $this->assertDatabaseCount('items_reserva', 2);
    $this->assertDatabaseHas('items_reserva', [
        'reserva_id' => $reserva->id, 'salida_id' => $salida1->id, 'cantidad_personas' => 3,
    ]);
    $this->assertDatabaseHas('items_reserva', [
        'reserva_id' => $reserva->id, 'salida_id' => $salida2->id, 'cantidad_personas' => 2,
    ]);

    expect($salida1->fresh()->cupos_disponibles)->toBe(7)
        ->and($salida2->fresh()->cupos_disponibles)->toBe(3);
});

test('si la segunda salida no tiene cupos no queda ningún registro y los cupos de la primera no cambian', function () {
    // Arrange
    $cliente = Cliente::factory()->create();
    $salida1 = Salida::factory()->create(['cupos_disponibles' => 10]);
    $salida2 = Salida::factory()->create(['cupos_disponibles' => 1]);

    // Act
    $respuesta = $this->postJson('/reservas', [
        'cliente_id' => $cliente->id,
        'items' => [
            ['salida_id' => $salida1->id, 'cantidad_personas' => 3],
            ['salida_id' => $salida2->id, 'cantidad_personas' => 2],
        ],
    ]);

    // Assert
    $respuesta->assertStatus(422);

    $this->assertDatabaseCount('reservas', 0);
    $this->assertDatabaseCount('items_reserva', 0);

    expect($salida1->fresh()->cupos_disponibles)->toBe(10)
        ->and($salida2->fresh()->cupos_disponibles)->toBe(1);
});
