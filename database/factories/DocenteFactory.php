<?php

namespace Database\Factories;

use App\Models\Docente;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Docente>
 */
class DocenteFactory extends Factory
{
    protected $model = Docente::class;

    public function definition(): array
    {
        $especialidades = ['Artes Plásticas', 'Música', 'Fotografía', 'Artes Escénicas', 'Cerámica y Escultura'];

        return [
            'nombre' => $this->faker->name(),
            'email' => $this->faker->unique()->safeEmail(),
            'especialidad' => $this->faker->randomElement($especialidades),
        ];
    }
}
