<?php

namespace Database\Factories;

use App\Models\Docente;
use App\Models\Taller;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Taller>
 */
class TallerFactory extends Factory
{
    protected $model = Taller::class;

    public function definition(): array
    {
        $categorias = ['Artes Plásticas', 'Música', 'Fotografía', 'Artes Escénicas'];
        $dias = ['Lunes', 'Martes', 'Miércoles', 'Jueves', 'Viernes', 'Sábado'];
        $horarios = ['09:30', '11:00', '14:30', '16:00', '18:00', '19:30'];

        return [
            'docente_id' => Docente::factory(),
            'nombre' => 'Taller de ' . ucfirst($this->faker->words(2, true)),
            'descripcion' => $this->faker->sentence(14),
            'categoria' => $this->faker->randomElement($categorias),
            'dia_semana' => $this->faker->randomElement($dias),
            'hora_inicio' => $this->faker->randomElement($horarios),
            'duracion_minutos' => $this->faker->randomElement([60, 90, 120, 150, 180]),
            'cupo' => $this->faker->numberBetween(5, 30),
            'precio' => $this->faker->randomFloat(2, 15000, 45000),
            'fecha_inicio' => $this->faker->dateTimeBetween('+5 days', '+45 days')->format('Y-m-d'),
        ];
    }
}
