<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\Alumno;

class PedidoFactory extends Factory
{
    public function definition(): array
    {
        return [
            'alumno_id' => Alumno::factory(),
            'libro_id' => rand(1, 20),
            'fecha' => $this->faker->date(),
        ];
    }
}
