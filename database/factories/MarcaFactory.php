<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\Marca;

class MarcaFactory extends Factory
{
    protected $model = Marca::class;

    public function definition(): array
    {
        return [
            'nombre' => $this->faker->company(),
            'pais_origen' => $this->faker->country(),
            'anio_fundacion' => $this->faker->numberBetween(1900, 2020),
            'fundador' => $this->faker->name(),
            'logo' => $this->faker->imageUrl(200, 200, 'business', true),
            'descripcion' => $this->faker->sentence(10),
            'tipo_empresa' => $this->faker->randomElement(['Lujo', 'Deportivo', 'Comercial']),
            'estado' => $this->faker->randomElement(['Activa', 'Inactiva']),
        ];
    }
}