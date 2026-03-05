<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\Vehiculo;
use App\Models\Marca;

class VehiculoFactory extends Factory
{
    protected $model = Vehiculo::class;

    public function definition(): array
    {
        return [
            'marca_id' => Marca::factory(),
            'modelo' => $this->faker->word(),
            'color' => $this->faker->safeColorName(),
            'precio' => $this->faker->numberBetween(2000000, 12000000),
            'kilometraje' => $this->faker->numberBetween(0, 200000),
            'estado' => $this->faker->randomElement(['Usado', 'Nuevo'])
        ];
    }
}