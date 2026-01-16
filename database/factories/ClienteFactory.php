<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Cliente>
 */
class ClienteFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'nombre' => $this->faker->name(),
            // Phone: Starts with 6, 7, 8, or 9. Total 9 digits.
            'telefono' => $this->faker->regexify('[6-9][0-9]{8}'),
            'tarjetaCredito' => $this->faker->creditCardNumber(),
        ];
    }
}
