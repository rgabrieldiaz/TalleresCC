<?php

namespace Database\Seeders;

use App\Models\Inscripcion;
use App\Models\Taller;
use Faker\Factory as Faker;
use Illuminate\Database\Seeder;

class InscripcionSeeder extends Seeder
{
    /**
     * Genera más de 60 inscripciones realistas respetando cupos y unicidad de email por taller.
     * Garantiza al menos 1 taller completo (sin cupo) y al menos 1 taller vacío (0 inscriptos).
     */
    public function run(): void
    {
        $faker = Faker::create('es_AR');
        $talleres = Taller::all();

        if ($talleres->isEmpty()) {
            return;
        }

        foreach ($talleres as $taller) {
            // Dejar explícitamente el taller de Cianotipia vacío (0 inscriptos)
            if (str_contains($taller->nombre, 'Cianotipia')) {
                continue;
            }

            // Dejar explícitamente el taller de Cerámica 100% completo (inscriptos == cupo)
            if (str_contains($taller->nombre, 'Cerámica')) {
                $cantidad = $taller->cupo;
            } else {
                // Entre 3 y cupo - 1 para que tengan cupos disponibles
                $maxPosible = max(3, $taller->cupo - 2);
                $cantidad = rand(3, min(6, $maxPosible));
            }

            $emailsUsados = [];
            for ($i = 0; $i < $cantidad; $i++) {
                do {
                    $email = $faker->safeEmail();
                } while (in_array($email, $emailsUsados, true));

                $emailsUsados[] = $email;

                Inscripcion::create([
                    'taller_id' => $taller->id,
                    'nombre_alumno' => $faker->name(),
                    'email' => $email,
                    'telefono' => $faker->optional(0.85)->phoneNumber(),
                ]);
            }
        }
    }
}
