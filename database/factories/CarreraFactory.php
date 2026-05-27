<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class CarreraFactory extends Factory
{
    public function definition(): array
    {
        return [
            'nombre' => $this->faker->randomElement([
                'Sistemas',
                'Contabilidad',
                'Derecho',
                'Arquitectura'
            ]),
            'descripcion' => $this->faker->sentence(),
        ];
    }
}
