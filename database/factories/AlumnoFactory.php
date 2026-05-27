<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\Carrera;

class AlumnoFactory extends Factory
{
    public function definition(): array
    {
        return [
            'dni' => $this->faker->unique()->numerify('########'),
            'nombre' => $this->faker->firstName(),
            'apellido' => $this->faker->lastName(),
            'direccion' => $this->faker->address(),
            'carrera_id' => Carrera::factory(),
        ];
    }
}